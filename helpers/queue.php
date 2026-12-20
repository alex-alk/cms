
<?php

function enqueue_job(
    PDO $pdo,
    string $type,
    array $payload,
    string $queue = 'default',
    int $maxAttempts = 3
): int {
    $stmt = $pdo->prepare("
        INSERT INTO jobs (
            queue,
            payload,
            max_attempts,
            available_at
        ) VALUES (
            :queue,
            :payload,
            :max_attempts,
            NOW()
        )
    ");

    $stmt->execute([
        'queue' => $queue,
        'payload' => json_encode(
            array_merge($payload, ['type' => $type]),
            JSON_THROW_ON_ERROR
        ),
        'max_attempts' => $maxAttempts
    ]);

    return (int) $pdo->lastInsertId();
}


function reserve_job(
    PDO $pdo,
    string $workerId,
    string $queue = 'default'
): ?array {
    $pdo->beginTransaction();

    try {
        $stmt = $pdo->prepare("
            SELECT *
            FROM jobs
            WHERE queue = :queue
              AND (
                  reserved_at IS NULL
                  OR reserved_at < DATE_SUB(NOW(), INTERVAL 5 MINUTE)
              )
              AND available_at <= NOW()
              AND attempts < max_attempts
            ORDER BY id ASC
            LIMIT 1
            FOR UPDATE
        ");

        $stmt->execute(['queue' => $queue]);

        $job = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$job) {
            $pdo->commit();
            return null;
        }

        $token = bin2hex(random_bytes(16));

        $stmt = $pdo->prepare("
            UPDATE jobs
            SET reserved_at = NOW(),
                reserved_by = :worker_id,
                reservation_token = :token,
                attempts = attempts + 1
            WHERE id = :id
        ");

        $stmt->execute([
            'worker_id' => $workerId,
            'token' => $token,
            'id' => $job['id']
        ]);

        $pdo->commit();

        $job['attempts']++;
        $job['reserved_by'] = $workerId;
        $job['reservation_token'] = $token;

        $job['payload'] = json_decode(
            $job['payload'],
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        return $job;

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $e;
    }
}

function complete_job(PDO $pdo, array $job): void
{
    $stmt = $pdo->prepare("
        DELETE FROM jobs
        WHERE id = ?
          AND reservation_token = ?
    ");

    $stmt->execute([
        $job['id'],
        $job['reservation_token']
    ]);

    if ($stmt->rowCount() !== 1) {
        throw new RuntimeException(
            "Rezervarea job-ului nu mai aparține acestui worker."
        );
    }
}


function fail_job(
    PDO $pdo,
    array $job,
    Throwable $error
): void {
    $jobId = (int) $job['id'];
    $attempts = (int) $job['attempts'];
    $maxAttempts = (int) $job['max_attempts'];
    $reservationToken = $job['reservation_token'] ?? null;

    if (!$reservationToken) {
        throw new RuntimeException(
            "Token-ul rezervării job-ului lipsește."
        );
    }

    // Mai avem încercări disponibile.
    if ($attempts < $maxAttempts) {
        $stmt = $pdo->prepare("
            UPDATE jobs
            SET reserved_at = NULL,
                reserved_by = NULL,
                reservation_token = NULL,
                available_at = DATE_ADD(NOW(), INTERVAL 30 SECOND)
            WHERE id = ?
              AND reservation_token = ?
        ");

        $stmt->execute([
            $jobId,
            $reservationToken
        ]);

        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException(
                "Rezervarea job-ului nu mai aparține acestui worker."
            );
        }

        return;
    }

    // Nu mai avem încercări disponibile.
    $pdo->beginTransaction();

    try {
        $stmt = $pdo->prepare("
            DELETE FROM jobs
            WHERE id = ?
              AND reservation_token = ?
        ");

        $stmt->execute([
            $jobId,
            $reservationToken
        ]);

        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException(
                "Rezervarea job-ului nu mai aparține acestui worker."
            );
        }

        // Marcăm importul ca eșuat, dacă încă este în desfășurare.
        $importId = (int) ($job['payload']['import_id'] ?? 0);

        if ($importId > 0) {
            $stmt = $pdo->prepare("
                UPDATE import_jobs
                SET status = 'failed',
                    error = ?,
                    finished_at = NOW()
                WHERE id = ?
                  AND status IN ('pending', 'running')
            ");

            $stmt->execute([
                $error->getMessage(),
                $importId
            ]);
        }

        $pdo->commit();

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $e;
    }
}


function execute_job(PDO $pdo, array $job): void
{
    $payload = $job['payload'];

    $type = $payload['type'] ?? null;
    $provider = $payload['provider'] ?? null;
    $importId = (int) ($payload['import_id'] ?? 0);

    if (!in_array($type, ['download_hotels', 'download_geography'], true)) {
        throw new RuntimeException("Tip de job necunoscut: {$type}");
    }
    

    if (!$importId) {
        throw new RuntimeException("Import ID invalid.");
    }

    switch ($provider) {
        case 'amara':
            require_once __DIR__ . '/../services/amara.php';
            switch ($type) {
                case 'download_geography':
                    amara_download_geography($pdo, $job);
                    break;

                case 'download_hotels':
                    amara_download_hotels($pdo, $job);
                    break;
            }
            break;

        case 'tui':
            require_once __DIR__ . '/../services/tui.php';
            switch ($type) {
                case 'download_geography':
                    tui_download_geography($pdo, $job);
                    break;

                case 'download_hotels':
                    tui_download_hotels($pdo, $job);
                    break;
            }
            break;

        default:
            throw new RuntimeException("Furnizor necunoscut: {$provider}");
    }
}

function heartbeat_job(PDO $pdo, array $job): bool
{
    $stmt = $pdo->prepare("
        UPDATE jobs
        SET reserved_at = NOW()
        WHERE id = :id
          AND reservation_token = :token
    ");

    $stmt->execute([
        'id' => $job['id'],
        'token' => $job['reservation_token']
    ]);

    // Verificăm dacă rezervarea încă aparține acestui worker.
    $stmt = $pdo->prepare("
        SELECT 1
        FROM jobs
        WHERE id = :id
          AND reservation_token = :token
        LIMIT 1
    ");

    $stmt->execute([
        'id' => $job['id'],
        'token' => $job['reservation_token']
    ]);

    return (bool) $stmt->fetchColumn();
}
