<?php

require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../helpers/queue.php';

function check_connection(): bool 
{
    return json_response(['response' => true]);
}

function download_hotels(): bool
{
    
    return json_response(['response' => true]);
}

function download_geography(): bool
{
    global $pdo, $requestData;

    $provider = $requestData['provider'];

    // Momentan este implementat importul geografiei doar pentru Amara.
    if ($provider !== 'amara') {
        http_response_code(400);

        return json_response([
            'response' => false,
            'message' => 'Furnizorul nu este suportat pentru importul geografiei.'
        ]);
    }

    $pdo->beginTransaction();

    try {
        // Creăm înregistrarea importului.
        $stmt = $pdo->prepare("
            INSERT INTO import_jobs (
                provider,
                type,
                status,
                message
            ) VALUES (
                :provider,
                'download_geography',
                'pending',
                'Import programat.'
            )
        ");

        $stmt->execute([
            'provider' => $provider
        ]);

        $importId = (int) $pdo->lastInsertId();

        // Adăugăm jobul în coadă.
        $jobId = enqueue_job(
            $pdo,
            'download_geography',
            [
                'provider' => $provider,
                'import_id' => $importId
            ]
        );

        $pdo->commit();

        return json_response([
            'response' => true,
            'import_id' => $importId,
            'job_id' => $jobId,
            'status' => 'pending'
        ]);

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        http_response_code(500);

        return json_response([
            'response' => false,
            'message' => 'Nu s-a putut programa importul.'
        ]);
    }
}