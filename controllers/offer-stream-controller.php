<?php

require_once __DIR__ . '/../helpers/curl-multi-fake.php';
require_once __DIR__ . '/../helpers/client-offers.php';
require_once __DIR__ . '/../helpers/departure-availability.php';
require_once __DIR__ . '/../services/amara.php';
require_once __DIR__ . '/../services/tui.php';

if (session_status() === PHP_SESSION_ACTIVE) {
    session_write_close();
}

header('Content-Type: text/event-stream; charset=utf-8');
header('Cache-Control: no-cache');
header('X-Accel-Buffering: no');
set_time_limit(0);

function atravel_send_event(string $event, array $data): void
{
    echo "event: {$event}\n";
    echo 'data: ' . json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE) . "\n\n";
    if (ob_get_level() > 0) {
        ob_flush();
    }
    flush();
}

$filters = [];
foreach (['destination', 'departure_city', 'departure_date', 'duration', 'board', 'max_price'] as $key) {
    $filters[$key] = is_string($_GET[$key] ?? null) ? trim($_GET[$key]) : '';
}

if ($filters['departure_date'] !== '' || $filters['duration'] !== '') {
    [$availability, $availabilityError] = atravel_departure_availability();
    if ($availabilityError !== '' || !atravel_departure_filter_valid($availability, $filters)) {
        atravel_send_event('invalid', ['message' => 'Data sau durata selectată nu este disponibilă pentru această rută.']);
        return;
    }
}

// Întârzierile sunt independente și pot fi ajustate pentru testare.
$requests = [
    'amara' => ['delay_ms' => 1000, 'callback' => fn() => amara_get_offers(false)],
    'tui' => ['delay_ms' => 3000, 'callback' => fn() => tui_get_offers(false)],
];

atravel_send_event('start', ['providers' => array_keys($requests)]);

foreach (curl_multi_fake($requests, 8000) as $result) {
    if (connection_aborted()) {
        break;
    }
    $cards = [];
    $offers = [];
    if ($result['status'] === 'complete') {
        foreach ($result['response']['offers'] as $offer) {
            $offer = atravel_prepare_offer($offer, $result['provider']);
            if (atravel_offer_matches($offer, $filters)) {
                $offers[] = $offer;
                $cards[] = atravel_render_offer_card($offer);
            }
        }
    }
    atravel_send_event('provider', [
        'provider' => $result['provider'],
        'status' => $result['status'],
        'cards' => $cards,
        'offers' => $offers,
        'count' => count($cards),
    ]);
}

atravel_send_event('complete', []);
