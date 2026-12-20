
<?php

function start_import(PDO $pdo, int $importId, string $step): void
{
    $stmt = $pdo->prepare("
        UPDATE import_jobs
        SET status = 'running',
            current_step = :step,
            started_at = COALESCE(started_at, NOW()),
            message = 'Importul este în desfășurare.',
            error = NULL
        WHERE id = :id
          AND status IN ('pending', 'running')
    ");

    $stmt->execute([
        'step' => $step,
        'id' => $importId
    ]);

    $stmt = $pdo->prepare("
        SELECT status
        FROM import_jobs
        WHERE id = ?
    ");
    $stmt->execute([$importId]);

    if ($stmt->fetchColumn() !== 'running') {
        throw new RuntimeException(
            "Importul {$importId} nu poate fi pornit."
        );
    }
}

function update_import_progress(
    PDO $pdo,
    int $importId,
    string $step,
    int $processed,
    ?int $total = null,
    ?string $message = null
): void {
    $stmt = $pdo->prepare("
        UPDATE import_jobs
        SET current_step = :step,
            processed = :processed,
            total = :total,
            message = :message
        WHERE id = :id
          AND status = 'running'
    ");

    $stmt->execute([
        'step' => $step,
        'processed' => $processed,
        'total' => $total,
        'message' => $message,
        'id' => $importId
    ]);

    $stmt = $pdo->prepare("
        SELECT status
        FROM import_jobs
        WHERE id = ?
    ");
    $stmt->execute([$importId]);

    if ($stmt->fetchColumn() !== 'running') {
        throw new RuntimeException(
            "Importul {$importId} nu mai este în desfășurare."
        );
    }
}

function complete_import(PDO $pdo, int $importId): void
{
    $stmt = $pdo->prepare("
        UPDATE import_jobs
        SET status = 'completed',
            message = 'Import finalizat cu succes.',
            finished_at = NOW()
        WHERE id = :id
          AND status = 'running'
    ");

    $stmt->execute(['id' => $importId]);

    if ($stmt->rowCount() !== 1) {
        throw new RuntimeException(
            "Importul {$importId} nu a putut fi finalizat."
        );
    }
}

function fail_import(
    PDO $pdo,
    int $importId,
    string $error
): void {
    $stmt = $pdo->prepare("
        UPDATE import_jobs
        SET status = 'failed',
            error = :error,
            message = 'Importul a eșuat.',
            finished_at = NOW()
        WHERE id = :id
          AND status IN ('pending', 'running')
    ");

    $stmt->execute([
        'error' => $error,
        'id' => $importId
    ]);
}

