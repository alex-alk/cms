<?php
$layout_title = 'Căutare oferte';
$breadcrumbs = ['Products', 'Offers', 'Căutare'];
require __DIR__ . '/common/layout-begin.php';
?>

<style>
    .offer-filters {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 1rem;
    }
    .offer-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 1rem;
        margin-top: 1.5rem;
    }
    .offer-table-wrap { overflow-x: auto; }
    .offer-table { width: 100%; border-collapse: collapse; text-align: left; }
    .offer-table th, .offer-table td { padding: 1rem 0.75rem; }
    .offer-table th { background: rgba(238, 242, 247, 0.5); }
    .offer-table td { border-top: 1px solid rgb(229, 232, 235); }
</style>

<section class="card">
    <h4 class="card-title">Filtre de căutare</h4>
    <p><a href="/client-offers">Deschide pagina pentru clienți</a></p>
    <p class="card-description">Caută după destinație, oraș de plecare, dată și durata sejurului.</p>
    <hr>
    <form method="get" action="/offer-search" id="admin-offer-form">
        <div class="offer-filters">
            <?php foreach ([
                'destination' => ['Destinație', $destinations],
                'departure_city' => ['Oraș de plecare', $departureCities],
                'duration' => ['Durata sejurului', array_map('strval', $availableNights)]
            ] as $key => [$label, $options]): ?>
                <div>
                    <label class="label" for="offer-<?= $key ?>"><?= $label ?></label>
                    <select class="select input" id="offer-<?= $key ?>" name="<?= $key ?>">
                        <option value="">Toate</option>
                        <?php foreach ($options as $option): ?>
                            <option value="<?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>"
                                <?= $filters[$key] === $option ? 'selected' : '' ?>>
                                <?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?><?= $key === 'duration' ? ' nopți' : '' ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>
            <?php endforeach ?>
            <?php
            $departureFormId = 'admin-offer-form';
            require __DIR__ . '/common/departure-date.php';
            ?>
        </div>
        <div class="offer-actions">
            <button type="submit" name="search" value="1" class="btn btn-primary">Caută oferte</button>
            <a href="/offer-search">Resetează filtrele</a>
        </div>
    </form>
    <?php if ($availabilityError !== ''): ?>
        <p role="status"><?= htmlspecialchars($availabilityError, ENT_QUOTES, 'UTF-8') ?> <a href="/import-departures">Import plecări</a></p>
    <?php elseif (!$departureAvailability): ?>
        <p role="status">Nu există plecări importate. <a href="/import-departures">Importă plecări</a></p>
    <?php endif ?>
</section>

<section class="card">
    <h4 class="card-title">Rezultate</h4>
    <div id="admin-provider-status" class="admin-provider-status" role="status" aria-live="polite" hidden></div>
    <p id="admin-result-count" class="card-description" <?= !$searched ? 'hidden' : '' ?>><?= count($offers) ?> oferte afișate.</p>
    <p id="admin-empty" class="card-description" <?= $searched && ($offers || $error !== '') ? 'hidden' : '' ?>>
        <?= $searched ? 'Nu există oferte care să corespundă filtrelor.' : 'Completează filtrele sau caută toate ofertele disponibile.' ?>
    </p>
    <?php if ($error !== ''): ?>
        <p role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif ?>
        <div class="offer-table-wrap" id="admin-table-wrap" <?= !$offers ? 'hidden' : '' ?>>
            <table class="offer-table">
                <thead>
                    <tr>
                        <th>Hotel</th><th>Destinație</th><th>Plecare</th><th>Perioadă</th><th>Furnizor</th><th>Preț</th>
                    </tr>
                </thead>
                <tbody id="admin-offer-rows">
                    <?php foreach ($offers as $offer): ?>
                        <tr>
                            <?php foreach (['hotel_name', 'destination', 'departure_city'] as $key): ?>
                                <td><?= htmlspecialchars($offer[$key], ENT_QUOTES, 'UTF-8') ?></td>
                            <?php endforeach ?>
                            <td><?= htmlspecialchars($offer['departure_date'] . ' – ' . $offer['return_date'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($offer['provider'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= number_format((float) $offer['price'], 2, ',', '.') ?> <?= htmlspecialchars($offer['currency'], ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
</section>

<style>
    [hidden] { display: none !important; }
    .admin-provider-status { display: flex; flex-wrap: wrap; gap: .5rem; margin: .75rem 0; }
    .admin-provider-badge { display: inline-flex; align-items: center; gap: .5rem; padding: .3rem .7rem; border-radius: 1rem; background: #e8eefb; color: #355184; }
    .admin-provider-badge.pending::before { content: ""; width: 14px; height: 14px; box-sizing: border-box; border: 2px solid #aebfe0; border-top-color: #355184; border-radius: 50%; animation: admin-loading .8s linear infinite; }
    .admin-provider-badge.complete { background: #e1f4e9; color: #256343; }
    .admin-provider-badge.failed { background: #fff0dc; color: #804b10; }
    @keyframes admin-loading { to { transform: rotate(360deg); } }
    @media (prefers-reduced-motion: reduce) { .admin-provider-badge.pending::before { animation: none; } }
</style>
<script src="/js/admin-offer-search.js?v=<?= filemtime(__DIR__ . '/../public/js/admin-offer-search.js') ?>" defer></script>
<script src="/js/departure-picker.js?v=<?= filemtime(__DIR__ . '/../public/js/departure-picker.js') ?>" defer></script>
<link rel="stylesheet" href="/css/departure-picker.css?v=<?= filemtime(__DIR__ . '/../public/css/departure-picker.css') ?>">
<?php require __DIR__ . '/common/layout-end.php'; ?>
