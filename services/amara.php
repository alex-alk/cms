<?php


function get_geography(): array
{
    $file = __DIR__ . '/../to_data/amara/geography.json';
    $json = file_get_contents($file);
    // Fake request 
    sleep(3);

    $records = json_decode($json, true, 512, JSON_THROW_ON_ERROR);

    return $records;
}

function get_hotels(): array
{
    $file = __DIR__ . '/../to_data/amara/hotels.json';
    $json = file_get_contents($file);
    // Fake request
    sleep(3);

    $records = json_decode($json, true, 512, JSON_THROW_ON_ERROR);

    return $records;
}

function amara_get_offers(bool $simulateDelay = true): array
{
    $file = __DIR__ . '/../to_data/amara/offers.json';
    $json = file_get_contents($file);
    // Simulăm timpul de răspuns al API-ului.
    if ($simulateDelay) {
        sleep(3);
    }

    return json_decode($json, true, 512, JSON_THROW_ON_ERROR);
}

function amara_get_departures(): array
{
    $json = file_get_contents(__DIR__ . '/../to_data/amara/departures.json');
    sleep(3);
    return json_decode($json, true, 512, JSON_THROW_ON_ERROR);
}
