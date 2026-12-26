<?php
$layout_title = 'Panou principal';
$breadcrumbs = ['Acasă'];
$styles = ['/css/dashboard.css'];

$escape = static fn($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$formatDate = static function ($value) {
    if (!$value) {
        return '—';
    }
    $date = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $value);
    return $date ? $date->format('d.m.Y H:i') : $value;
};
$statusLabels = [
    'completed' => 'Finalizat',
    'running' => 'În desfășurare',
    'pending' => 'În așteptare',
    'failed' => 'Eșuat',
];
$typeLabels = [
    'download_geography' => 'Geografie',
    'download_hotels' => 'Hoteluri',
];
require __DIR__ . '/common/layout-begin.php';
?>

<div class="dashboard">
    <div class="dashboard-intro">
        <div>
            <h1>Bine ai venit în ATravel</h1>
            <p>O privire de ansamblu asupra catalogului și importurilor.</p>
        </div>
    </div>

    <?php if ($dataUnavailable): ?>
        <div class="dashboard-notice" role="status">Unele date nu sunt disponibile momentan. Verifică dacă baza de date și tabelele necesare sunt disponibile.</div>
    <?php endif; ?>

    <div class="dashboard-stats">
        <?php foreach ([
            ['hotels', 'Hoteluri în catalog', 'fa-hotel'],
            ['cities', 'Orașe în catalog', 'fa-city'],
            ['departures', 'Plecări importate', 'fa-plane-departure'],
            ['providers', 'Furnizori cu importuri', 'fa-layer-group'],
        ] as [$key, $label, $icon]): ?>
            <div class="dashboard-stat">
                <span class="dashboard-icon"><i class="fa-solid <?= $icon ?>" aria-hidden="true"></i></span>
                <div>
                    <p><?= $escape($label) ?></p>
                    <strong><?= $stats[$key] === null ? '—' : number_format($stats[$key], 0, ',', '.') ?></strong>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <section class="dashboard-panel">
        <h2>Starea importurilor</h2>
        <p>Ultimul import înregistrat pentru fiecare furnizor.</p>
        <?php if ($imports === null): ?>
            <p>Datele despre importuri nu sunt disponibile.</p>
        <?php elseif (!$imports): ?>
            <p>Nu există importuri înregistrate încă.</p>
        <?php else: ?>
            <div class="dashboard-table-wrap">
                <table class="dashboard-table">
                    <thead><tr><th>Furnizor</th><th>Tip</th><th>Stare</th><th>Ultimul import reușit</th></tr></thead>
                    <tbody>
                    <?php foreach ($imports as $item): ?>
                        <?php $status = isset($statusLabels[$item['status']]) ? $item['status'] : 'unknown'; ?>
                        <tr>
                            <td><?= $escape(ucfirst($item['provider'])) ?></td>
                            <td><?= $escape($typeLabels[$item['type']] ?? $item['type']) ?></td>
                            <td><span class="dashboard-badge dashboard-badge-<?= $status ?>"><?= $escape($statusLabels[$status] ?? 'Necunoscut') ?></span></td>
                            <td><?= $escape($formatDate($item['last_success'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <div class="dashboard-bottom">
        <section class="dashboard-panel">
            <h2>Importuri eșuate recent</h2>
            <?php if ($failures === null): ?>
                <p>Datele despre erori nu sunt disponibile.</p>
            <?php elseif (!$failures): ?>
                <p>Nu există importuri eșuate înregistrate.</p>
            <?php else: ?>
                <ul class="dashboard-list">
                <?php foreach ($failures as $item): ?>
                    <li>
                        <span><?= $escape(ucfirst($item['provider'])) ?> · <?= $escape($typeLabels[$item['type']] ?? $item['type']) ?></span>
                        <small><?= $escape($formatDate($item['finished_at'] ?? $item['started_at'])) ?></small>
                    </li>
                <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
        <section class="dashboard-panel">
            <h2>Acces rapid</h2>
            <div class="dashboard-links">
                <a href="/offer-search">Caută oferte <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                <a href="/import-geography">Importă geografie <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                <a href="/import-hotels">Importă hoteluri <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                <a href="/import-departures">Importă plecări <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        </section>
    </div>
</div>

<?php require __DIR__ . '/common/layout-end.php'; ?>
