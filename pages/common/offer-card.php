<article class="result-card" data-price="<?= $escape($offer['price']) ?>" data-date="<?= $escape($offer['departure_date']) ?>">
    <img class="hotel-image" src="<?= $escape($photoUrl($offer['destination'])) ?>" alt="" loading="lazy">
    <div class="hotel-info">
        <p class="location"><?= $escape($offer['destination']) ?></p>
        <h3><?= $escape($offer['hotel_name']) ?></h3>
        <ul class="trip-details">
            <li><?= $escape($offer['departure_city']) ?> · <?= $escape($offer['departure_date']) ?></li>
            <li><?= $offer['duration'] ?> nopți · <?= $escape($offer['board']) ?></li>
        </ul>
        <details>
            <summary>Detalii sejur</summary>
            <p>Întoarcere <?= $escape($offer['return_date']) ?></p>
            <p>Cameră <?= $escape($offer['room_type']) ?> · <?= $escape(strtoupper($offer['provider'])) ?></p>
        </details>
    </div>
    <div class="price-block">
        <span>Preț ofertă</span>
        <strong><?= number_format((float) $offer['price'], 2, ',', '.') ?> <small><?= $escape($offer['currency']) ?></small></strong>
        <span class="provider-tag"><?= $escape(strtoupper($offer['provider'])) ?></span>
    </div>
</article>
