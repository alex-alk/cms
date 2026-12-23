<?php

function atravel_offer_matches(array $offer, array $filters): bool
{
    foreach (['destination', 'departure_city', 'departure_date', 'board'] as $key) {
        if (($filters[$key] ?? '') !== '' && $offer[$key] !== $filters[$key]) {
            return false;
        }
    }

    if (($filters['duration'] ?? '') !== '' && (string) $offer['duration'] !== $filters['duration']) {
        return false;
    }

    return ($filters['max_price'] ?? '') === '' ||
        !is_numeric($filters['max_price']) ||
        $offer['price'] <= (float) $filters['max_price'];
}

function atravel_prepare_offer(array $offer, string $provider): array
{
    $offer['provider'] = $provider;
    $offer['duration'] = (int) (new DateTimeImmutable($offer['departure_date']))
        ->diff(new DateTimeImmutable($offer['return_date']))->format('%a');
    return $offer;
}

function atravel_destination_photo(string $destination): string
{
    $photos = [
        'Antalya' => 'photo-1541430562265-1436aaf01758',
        'Belek' => 'photo-1571896349842-33c89424de2d',
        'Side' => 'photo-1507525428034-b723cf961d3e',
        'Bodrum' => 'photo-1533105079780-92b9be482077',
    ];
    return 'https://images.unsplash.com/' .
        ($photos[$destination] ?? 'photo-1500530855697-b586d89ba3ee') . '?auto=format&fit=crop&w=800&q=80';
}

function atravel_render_offer_card(array $offer): string
{
    $escape = fn($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    $photoUrl = 'atravel_destination_photo';
    ob_start();
    require __DIR__ . '/../pages/common/offer-card.php';
    return ob_get_clean();
}
