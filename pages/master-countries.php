<?php
$layout_title = 'Țări master';
$breadcrumbs = ['Geografie', 'Master', 'Țări'];
$escape = static fn($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
require __DIR__ . '/common/layout-begin.php';
?>

<div class="card">
    <div class="flex items-center justify-between mb-6">
        <h4 class="card-title">Țări master</h4>
        <?php if (!$loadError): ?>
            <span><?= count($countries) ?> țări afișate</span>
        <?php endif; ?>
    </div>

    <form action="/master-countries" method="get" class="flex items-center gap-3 mb-6">
        <input class="input" type="search" name="q" value="<?= $escape($search) ?>" placeholder="Caută după nume sau cod ISO" aria-label="Caută după nume sau cod ISO">
        <button class="btn btn-primary" type="submit">Caută</button>
        <?php if ($search !== ''): ?>
            <a href="/master-countries">Resetează</a>
        <?php endif; ?>
    </form>

    <?php if ($loadError): ?>
        <p>Lista țărilor nu a putut fi încărcată. Verifică disponibilitatea bazei de date.</p>
    <?php elseif (!$countries): ?>
        <p><?= $search !== '' ? 'Nu există țări care corespund căutării.' : 'Nu există încă țări în catalogul master.' ?></p>
    <?php else: ?>
        <div style="overflow-x: auto">
            <table class="w-full">
                <thead class="bg text-left" style="--bg: rgba(238,242,247,0.5)">
                    <tr>
                        <th class="px py" style="--px: 2; --py: 4">ID</th>
                        <th>Nume țară</th>
                        <th>Cod ISO</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($countries as $country): ?>
                        <tr class="border-t-width border-t-color" style="--border-t-color: rgb(229,232,235)">
                            <td class="px py" style="--px: 2; --py: 4"><?= $escape($country['id']) ?></td>
                            <td><?= $escape($country['name']) ?></td>
                            <td><?= $escape($country['iso2'] ?? '—') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/common/layout-end.php'; ?>
