<?php

require_once __DIR__ . '/../database/connection.php';

function atravel_departure_availability(): array
{
    try {
        $stmt = get_PDO()->query('SELECT DISTINCT departure_city, arrival_city, departure_date, nights
            FROM provider_departures ORDER BY departure_date, arrival_city, departure_city, nights');
        return [$stmt->fetchAll(PDO::FETCH_ASSOC), ''];
    } catch (PDOException $e) {
        return [[], 'Datele de plecare nu sunt disponibile momentan. Verifică migrarea și importul plecărilor.'];
    }
}

function atravel_departure_choices(array $rows, array $filters): array
{
    $dates = [];
    $nights = [];
    foreach ($rows as $row) {
        if (($filters['destination'] ?? '') !== '' && $row['arrival_city'] !== $filters['destination']) {
            continue;
        }
        if (($filters['departure_city'] ?? '') !== '' && $row['departure_city'] !== $filters['departure_city']) {
            continue;
        }
        $dates[$row['departure_date']] = true;
        if (($filters['departure_date'] ?? '') === '' || $row['departure_date'] === $filters['departure_date']) {
            $nights[(int) $row['nights']] = true;
        }
    }
    $dates = array_keys($dates);
    $nights = array_keys($nights);
    sort($dates);
    sort($nights);
    return [$dates, $nights];
}

function atravel_departure_filter_valid(array $rows, array $filters): bool
{
    if (($filters['departure_date'] ?? '') === '' && ($filters['duration'] ?? '') === '') {
        return true;
    }
    foreach ($rows as $row) {
        if (($filters['destination'] ?? '') !== '' && $row['arrival_city'] !== $filters['destination']) continue;
        if (($filters['departure_city'] ?? '') !== '' && $row['departure_city'] !== $filters['departure_city']) continue;
        if (($filters['departure_date'] ?? '') !== '' && $row['departure_date'] !== $filters['departure_date']) continue;
        if (($filters['duration'] ?? '') !== '' && (string) $row['nights'] !== $filters['duration']) continue;
        return true;
    }
    return false;
}
