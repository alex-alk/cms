
<?php

if (PHP_SAPI !== 'cli') {
    exit("Worker-ul poate fi pornit doar din CLI.\n");
}

require __DIR__ . '/../database/connection.php';
require __DIR__ . '/../helpers/queue.php';
require __DIR__ . '/../helpers/import-progress.php';

// Identificăm procesul worker.
$workerId = gethostname() . '-' . getmypid();

echo "VTravel Worker started: {$workerId}\n";

while (true) {
    try {
        // Încercăm să rezervăm un job.
        $job = reserve_job($pdo, $workerId);

        if ($job === null) {
            // Nu există job-uri disponibile.
            sleep(2);
            continue;
        }

        echo sprintf(
            "[%s] Execut job #%d (attempt %d/%d)\n",
            date('Y-m-d H:i:s'),
            $job['id'],
            $job['attempts'],
            $job['max_attempts']
        );

        try {
            // Executăm job-ul.
            execute_job($pdo, $job);

            // Finalizăm job-ul.
            complete_job($pdo, $job);

            echo "Job #{$job['id']} completed.\n";

        } catch (Throwable $e) {
            echo "Job #{$job['id']} failed: {$e->getMessage()}\n";

            // Gestionăm reîncercarea sau eșecul definitiv.
            fail_job($pdo, $job, $e);
        }

    } catch (Throwable $e) {
        echo "Worker error: {$e->getMessage()}\n";

        sleep(2);
    }
}
