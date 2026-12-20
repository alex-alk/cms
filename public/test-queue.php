<?php

require '../database/connection.php';
require '../helpers/queue.php';

// 1. Creăm înregistrarea importului.
$stmt = $pdo->prepare("
    INSERT INTO import_jobs (provider, type, status)
    VALUES (?, ?, 'pending')
");

$stmt->execute([
    'amara',
    'download_hotels'
]);

$importId = (int) $pdo->lastInsertId();

// 2. Adăugăm job-ul în coadă.
$jobId = enqueue_job(
    $pdo,
    'download_hotels',
    [
        'import_id' => $importId,
        'provider' => 'amara'
    ]
);

echo "Import creat: {$importId}\n";
echo "Job creat: {$jobId}\n";