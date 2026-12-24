<?php

function tui_get_offers(bool $simulateDelay = true): array
{
    $file = __DIR__ . '/../to_data/tui/offers.json';
    $json = file_get_contents($file);
    // Simulăm timpul de răspuns al API-ului.
    if ($simulateDelay) {
        sleep(3);
    }

    return json_decode($json, true, 512, JSON_THROW_ON_ERROR);
}

function tui_get_departures(): array
{
    $json = file_get_contents(__DIR__ . '/../to_data/tui/departures.json');
    sleep(3);
    return json_decode($json, true, 512, JSON_THROW_ON_ERROR);
}

function tui_download_hotels(PDO $pdo, int $importId): void
{
    echo "Pornim importul TUI. Import ID: {$importId}\n";

    // Aici vom implementa request-urile API,
    // parsarea și salvarea hotelurilor în staging.

    sleep(2);

    echo "Importul TUI s-a terminat.\n";
}
