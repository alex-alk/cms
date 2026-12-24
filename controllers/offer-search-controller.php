<?php

require_once __DIR__ . '/../helpers/client-offers.php';
require_once __DIR__ . '/../helpers/departure-availability.php';

function offer_search(): void
{
    $filters = [];
    foreach (['destination', 'departure_city', 'departure_date', 'duration'] as $key) {
        $filters[$key] = is_string($_GET[$key] ?? null) ? trim($_GET[$key]) : '';
    }

    $searched = isset($_GET['search']);
    $error = '';
    $offers = [];
    $destinations = [];
    $departureCities = [];
    [$departureAvailability, $availabilityError] = atravel_departure_availability();
    if ($searched && !atravel_departure_filter_valid($departureAvailability, $filters)) {
        $error = $availabilityError !== '' ? $availabilityError : 'Data sau durata selectată nu este disponibilă pentru această rută.';
    }
    [$dateOptions, $availableNights] = atravel_departure_choices($departureAvailability, $filters);

    if ($searched && $filters['departure_date'] !== '') {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $filters['departure_date']);
        if (!$date || $date->format('Y-m-d') !== $filters['departure_date']) {
            $error = 'Data plecării nu este validă.';
        }
    }
    if ($searched && $filters['duration'] !== '' && !in_array($filters['duration'], array_map('strval', $availableNights), true)) {
        $error = 'Durata sejurului nu este validă.';
    }

    try {
        // Catalogul local furnizează opțiunile și rezultatele la reîncărcarea paginii.
        foreach (['amara', 'tui'] as $provider) {
            $file = __DIR__ . '/../to_data/' . $provider . '/offers.json';
            $data = json_decode(file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
            foreach ($data['offers'] as $offer) {
                $offer = atravel_prepare_offer($offer, $provider);
                if ($searched && $error === '' && atravel_offer_matches($offer, $filters)) {
                    $offers[] = $offer;
                }
            }
        }
        $destinations = array_values(array_unique(array_column($departureAvailability, 'arrival_city')));
        $departureCities = array_values(array_unique(array_column($departureAvailability, 'departure_city')));
        sort($destinations);
        sort($departureCities);
        usort($offers, fn($a, $b) => [$a['departure_date'], $a['price']] <=> [$b['departure_date'], $b['price']]);
    } catch (Throwable $e) {
        $error = 'Datele ofertelor nu sunt disponibile momentan.';
    }

    require __DIR__ . '/../pages/offer-search.php';
}
