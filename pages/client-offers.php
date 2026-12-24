<?php
$escape = fn($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rezultatele căutării | ATravel</title>
    <link rel="stylesheet" href="/css/client-offers.css?v=<?= filemtime(__DIR__ . '/../public/css/client-offers.css') ?>">
    <script src="/js/client-offers.js?v=<?= filemtime(__DIR__ . '/../public/js/client-offers.js') ?>" defer></script>
    <script src="/js/departure-picker.js?v=<?= filemtime(__DIR__ . '/../public/js/departure-picker.js') ?>" defer></script>
    <link rel="stylesheet" href="/css/departure-picker.css?v=<?= filemtime(__DIR__ . '/../public/css/departure-picker.css') ?>">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="/client-offers"><span aria-hidden="true">✈</span> ATravel</a>
            <span class="header-caption">Vacanțe și sejururi</span>
        </div>
    </header>

    <section class="search-band" aria-labelledby="search-heading">
        <div class="container">
            <h1 id="search-heading">Caută o vacanță</h1>
            <form method="get" action="/client-offers" id="offer-form" class="search-form">
                <input type="hidden" name="search" value="1">
                <label>Destinație
                    <select name="destination">
                        <option value="">Toate destinațiile</option>
                        <?php foreach ($searchDestinations as $destination): ?>
                            <option value="<?= $escape($destination) ?>" <?= $filters['destination'] === $destination ? 'selected' : '' ?>><?= $escape($destination) ?></option>
                        <?php endforeach ?>
                    </select>
                </label>
                <label>Oraș de plecare
                    <select name="departure_city">
                        <option value="">Toate orașele</option>
                        <?php foreach ($searchCities as $city): ?>
                            <option value="<?= $escape($city) ?>" <?= $filters['departure_city'] === $city ? 'selected' : '' ?>><?= $escape($city) ?></option>
                        <?php endforeach ?>
                    </select>
                </label>
                <?php
                $departureFormId = 'offer-form';
                require __DIR__ . '/common/departure-date.php';
                ?>
                <label>Durata sejurului
                    <select name="duration">
                        <option value="">Orice durată</option>
                        <?php foreach ($availableNights as $duration): ?>
                            <option value="<?= $duration ?>" <?= $filters['duration'] === (string) $duration ? 'selected' : '' ?>><?= $duration ?> nopți</option>
                        <?php endforeach ?>
                    </select>
                </label>
                <button class="primary-button" type="submit">Caută oferte</button>
            </form>
            <?php if ($availabilityError !== ''): ?>
                <p role="status">Datele de plecare nu sunt disponibile momentan.</p>
            <?php elseif (!$departureAvailability): ?>
                <p role="status">Nu există plecări disponibile momentan.</p>
            <?php endif ?>
        </div>
    </section>

    <section class="container inspiration" id="inspiration" <?= $searched ? 'hidden' : '' ?> aria-labelledby="inspiration-heading">
        <p class="eyebrow">INSPIRAȚIE PENTRU VACANȚĂ</p>
        <h2 id="inspiration-heading">Descoperă destinații</h2>
        <p class="inspiration-description">Alege o destinație pentru a explora ofertele disponibile.</p>
        <?php if ($error !== ''): ?>
            <p class="empty-state" role="alert"><?= $escape($error) ?></p>
        <?php else: ?>
            <div class="destination-grid">
                <?php foreach ($searchDestinations as $destination): ?>
                    <a class="destination-tile" data-destination="<?= $escape($destination) ?>"
                        href="/client-offers?<?= $escape(http_build_query(['search' => 1, 'destination' => $destination])) ?>">
                        <img src="<?= $escape(atravel_destination_photo($destination)) ?>" alt="" loading="lazy">
                        <span class="destination-caption">
                            <strong><?= $escape($destination) ?></strong>
                            <span>Vezi oferte <span aria-hidden="true">→</span></span>
                        </span>
                    </a>
                <?php endforeach ?>
            </div>
        <?php endif ?>
    </section>

    <main class="container results-layout" id="search-results" <?= !$searched ? 'hidden' : '' ?>>
        <aside class="filters" aria-labelledby="filters-heading">
            <div class="filter-heading">
                <h2 id="filters-heading">Filtre</h2>
                <a href="/client-offers">Resetează</a>
            </div>
            <div class="filter-group">
                <h3>Preț maxim</h3>
                <label class="price-input">
                    <input form="offer-form" type="number" name="max_price" min="0" step="0.01"
                        value="<?= $escape($filters['max_price']) ?>" placeholder="Fără limită">
                    <span>EUR</span>
                </label>
            </div>
            <div class="filter-group board-filter" role="group" aria-labelledby="board-heading">
                <h3 id="board-heading">Tip de masă</h3>
                <label class="radio-option">
                    <input form="offer-form" type="radio" name="board" value="" <?= $filters['board'] === '' ? 'checked' : '' ?>>
                    Toate
                </label>
                <?php foreach (array_keys($boards) as $board): ?>
                    <label class="radio-option">
                        <input form="offer-form" type="radio" name="board" value="<?= $escape($board) ?>" <?= $filters['board'] === $board ? 'checked' : '' ?>>
                        <?= $escape($board) ?>
                    </label>
                <?php endforeach ?>
            </div>
            <button form="offer-form" class="apply-button" type="submit">Aplică filtrele</button>
        </aside>

        <section class="results" aria-labelledby="results-heading">
            <div class="results-heading">
                <div>
                    <p class="eyebrow">VACANȚE DISPONIBILE</p>
                    <h2 id="results-heading">Rezultatele căutării</h2>
                    <p class="result-count" id="result-count" <?= !$searched ? 'hidden' : '' ?>><?= count($offers) ?> oferte găsite</p>
                </div>
                <label class="sort-label">Sortează după
                    <select name="sort" form="offer-form">
                        <option value="price" <?= $filters['sort'] === '' || $filters['sort'] === 'price' ? 'selected' : '' ?>>Preț crescător</option>
                        <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Preț descrescător</option>
                        <option value="date" <?= $filters['sort'] === 'date' ? 'selected' : '' ?>>Data plecării</option>
                    </select>
                </label>
            </div>
            <div class="provider-status" id="provider-status" role="status" aria-live="polite" hidden></div>
            <?php if ($error !== ''): ?>
                <p class="empty-state" role="alert"><?= $escape($error) ?></p>
            <?php endif ?>
            <p class="empty-state" id="empty-results" <?= !$searched || $offers || $error !== '' ? 'hidden' : '' ?>>Nu am găsit oferte. Încearcă alte filtre sau o altă perioadă.</p>
            <div class="offer-list" id="offer-list">
                <?php foreach ($offers as $offer): ?>
                    <?= atravel_render_offer_card($offer) ?>
                <?php endforeach ?>
            </div>
        </section>
    </main>
    <footer class="site-footer"><div class="container">ATravel · Oferte demonstrative</div></footer>
</body>
</html>
