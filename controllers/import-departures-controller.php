<?php

function index(): void
{
    require __DIR__ . '/../pages/import-departures.php';
}

function import(): bool
{
    require_once __DIR__ . '/../database/connection.php';
    require_once __DIR__ . '/../services/amara.php';
    require_once __DIR__ . '/../services/tui.php';

    $provider = getRequestData()['provider'] ?? '';
    if (!in_array($provider, ['amara', 'tui'], true)) {
        http_response_code(400);
        return json_response(['response' => false, 'message' => 'Furnizor necunoscut.']);
    }

    try {
        $data = $provider === 'amara' ? amara_get_departures() : tui_get_departures();
        if (($data['provider'] ?? '') !== $provider || !is_array($data['departures'] ?? null)) {
            throw new RuntimeException('Răspuns de plecări invalid.');
        }

        $records = [];
        foreach ($data['departures'] as $record) {
            $date = DateTimeImmutable::createFromFormat('!Y-m-d', $record['departure_date'] ?? '');
            if (empty($record['external_id']) || empty($record['departure_city']) ||
                empty($record['arrival_city']) || !$date ||
                $date->format('Y-m-d') !== $record['departure_date'] ||
                !isset($record['nights']) || !is_int($record['nights']) ||
                $record['nights'] < 1 || $record['nights'] > 65535) {
                throw new RuntimeException('O plecare are date invalide.');
            }
            $records[] = $record;
        }

        $pdo = get_PDO();
        $pdo->beginTransaction();
        // Răspunsul simulat reprezintă lista completă a furnizorului.
        $delete = $pdo->prepare('DELETE FROM provider_departures WHERE provider = ?');
        $delete->execute([$provider]);
        $insert = $pdo->prepare('INSERT INTO provider_departures
            (provider, external_id, departure_city, arrival_city, departure_date, nights)
            VALUES (?, ?, ?, ?, ?, ?)');
        foreach ($records as $record) {
            $insert->execute([
                $provider, $record['external_id'], $record['departure_city'],
                $record['arrival_city'], $record['departure_date'], $record['nights']
            ]);
        }
        $pdo->commit();
        return json_response(['response' => true, 'count' => count($records)]);
    } catch (Throwable $e) {
        if (isset($pdo) && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        http_response_code(500);
        return json_response(['response' => false, 'message' => 'Importul nu a reușit. Verifică migrarea și datele furnizorului.']);
    }
}
