<?php

/**
 * Simulează cereri simultane. Fiecare cerere are un delay în milisecunde
 * și un callback care este executat când răspunsul devine disponibil.
 * Rezultatele sunt furnizate în ordinea finalizării.
 */
function curl_multi_fake(array $requests, int $timeoutMs = 8000): Generator
{
    $start = hrtime(true);
    $pending = $requests;

    while ($pending) {
        $elapsedMs = (hrtime(true) - $start) / 1_000_000;

        foreach ($pending as $provider => $request) {
            if ($elapsedMs >= $timeoutMs && $request['delay_ms'] > $timeoutMs) {
                unset($pending[$provider]);
                yield ['provider' => $provider, 'status' => 'timeout'];
            } elseif ($elapsedMs >= $request['delay_ms']) {
                unset($pending[$provider]);
                try {
                    $response = $request['callback']();
                    yield ['provider' => $provider, 'status' => 'complete', 'response' => $response];
                } catch (Throwable $e) {
                    yield ['provider' => $provider, 'status' => 'error'];
                }
            }
        }

        if ($pending) {
            usleep(20_000);
        }
    }
}
