<?php

function index(): void
{
    require_once __DIR__ . '/../database/connection.php';

    $stats = [
        'hotels' => null,
        'cities' => null,
        'departures' => null,
        'providers' => null,
    ];
    $imports = null;
    $failures = null;
    $dataUnavailable = false;

    try {
        $pdo = get_PDO();
        $queries = [
            'hotels' => 'SELECT COUNT(*) FROM hotels',
            'cities' => 'SELECT COUNT(*) FROM master_cities',
            'departures' => 'SELECT COUNT(*) FROM provider_departures',
            'providers' => 'SELECT COUNT(DISTINCT provider) FROM import_jobs',
        ];

        foreach ($queries as $key => $query) {
            try {
                $stats[$key] = (int) $pdo->query($query)->fetchColumn();
            } catch (PDOException $e) {
                $dataUnavailable = true;
            }
        }

        try {
            $imports = $pdo->query("
                SELECT j.id, j.provider, j.type, j.status, j.started_at, j.finished_at,
                    (SELECT MAX(s.finished_at) FROM import_jobs s
                     WHERE s.provider = j.provider AND s.status = 'completed') AS last_success
                FROM import_jobs j
                INNER JOIN (
                    SELECT provider, MAX(id) AS id
                    FROM import_jobs
                    GROUP BY provider
                ) latest ON latest.id = j.id
                ORDER BY j.provider
            ")->fetchAll(PDO::FETCH_ASSOC);

            $failures = $pdo->query("
                SELECT id, provider, type, finished_at, started_at
                FROM import_jobs
                WHERE status = 'failed'
                ORDER BY id DESC
                LIMIT 5
            ")->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $dataUnavailable = true;
        }
    } catch (PDOException $e) {
        $dataUnavailable = true;
    }

    require __DIR__ . '/../pages/dashboard.php';
}
