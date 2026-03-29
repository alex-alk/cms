<?php /*$scripts = ['script.js'];*/

$page_title = 'Catalog countries';

require 'common/layout-begin.php'; ?>

<div class="card">
    <table class="w-full">
        <thead class="bg text-left" style="--bg: rgba(238,242,247,0.5)">
            <tr>
                <th class="px py" style="--px: 2; --py: 4">Name</th>
                <th>Nume</th>
                <th>Country code</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($countries as $country): ?>
                <tr class="border-t-width border-t-color" style="--border-t-color: rgb(229,232,235)">
                    <td class="px py" style="--px: 2; --py: 4">
                        <?= htmlspecialchars($country['name']) ?>
                    </td>
                    <td><?= htmlspecialchars($country['name_ro']) ?></td>
                    <td><?= htmlspecialchars($country['cc']) ?></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>


<a href="?route=logout">Logout</a>

<?php require 'common/layout-end.php'; ?>