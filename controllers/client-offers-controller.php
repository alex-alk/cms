<?php

require_once __DIR__ . '/../helpers/client-offers.php';
require_once __DIR__ . '/../helpers/departure-availability.php';

$filters = [];
foreach (['destination', 'departure_city', 'departure_date', 'duration', 'board', 'max_price', 'sort'] as $key) {
    $filters[$key] = is_string($_GET[$key] ?? null) ? trim($_GET[$key]) : '';
}

$destinations = [];
$cities = [];
$boards = [];
$offers = [];
$error = '';
$searched = isset($_GET['search']);
[$departureAvailability, $availabilityError] = atravel_departure_availability();
if ($searched && !atravel_departure_filter_valid($departureAvailability, $filters)) {
    $error = 'Data sau durata selectată nu este disponibilă pentru această rută.';
}
[$dateOptions, $availableNights] = atravel_departure_choices($departureAvailability, $filters);
$searchDestinations = array_values(array_unique(array_column($departureAvailability, 'arrival_city')));
$searchCities = array_values(array_unique(array_column($departureAvailability, 'departure_city')));
sort($searchDestinations);
sort($searchCities);

try {
    // Opțiunile formularului și afișarea inițială folosesc catalogul local.
    foreach (['amara', 'tui'] as $provider) {
        $file = __DIR__ . '/../to_data/' . $provider . '/offers.json';
        $data = json_decode(file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
        foreach ($data['offers'] as $offer) {
            $destinations[$offer['destination']] = true;
            $cities[$offer['departure_city']] = true;
            $boards[$offer['board']] = true;
            $offer = atravel_prepare_offer($offer, $provider);
            if ($searched && $error === '' && atravel_offer_matches($offer, $filters)) {
                $offers[] = $offer;
            }
        }
    }
    ksort($destinations);
    ksort($cities);
    ksort($boards);
    if ($filters['sort'] === 'date') {
        usort($offers, fn($a, $b) => $a['departure_date'] <=> $b['departure_date']);
    } elseif ($filters['sort'] === 'price_desc') {
        usort($offers, fn($a, $b) => $b['price'] <=> $a['price']);
    } else {
        usort($offers, fn($a, $b) => $a['price'] <=> $b['price']);
    }
} catch (Throwable $e) {
    $error = 'Ofertele nu sunt disponibile momentan. Încearcă din nou mai târziu.';
}

require __DIR__ . '/../pages/client-offers.php';
