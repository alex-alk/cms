<?php /*$scripts = ['script.js'];*/

$layout_title = 'Countries mapping';
$breadcrumbs = ['Geography', 'Mapping', 'Countries'];

require 'common/layout-begin.php'; ?>

<div class="card">
    <table class="w-full">
        <thead class="bg text-left" style="--bg: rgba(238,242,247,0.5)">
            <tr>
                <th class="px py" style="--px: 2; --py: 4">Provider</th>
                <th class="px py" style="--px: 2; --py: 4">Name</th>
                <th>Country code</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($staging_data ?? [] as $country): ?>
                <tr class="border-t-width border-t-color" style="--border-t-color: rgb(229,232,235)">
                    <td class="px py" style="--px: 2; --py: 4">
                        <?= htmlspecialchars($country['provider']) ?>
                    </td>
                    <td class="px py" style="--px: 2; --py: 4">
                        <?= htmlspecialchars($country['name']) ?>
                    </td>
                    <td><?= htmlspecialchars($country['iso2'] ?? '') ?></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>

<?php require 'common/layout-end.php'; ?>



