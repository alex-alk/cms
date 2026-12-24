<?php
$dateOptions = $dateOptions ?? [];
?>
<div class="departure-picker" data-form="<?= htmlspecialchars($departureFormId, ENT_QUOTES, 'UTF-8') ?>">
    <label class="departure-date-label" for="departure-date">Data plecării</label>
    <select class="departure-date-select input" id="departure-date" name="departure_date">
        <option value="">Orice dată</option>
        <?php foreach ($dateOptions as $date): ?>
            <option value="<?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?>" <?= $filters['departure_date'] === $date ? 'selected' : '' ?>><?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?></option>
        <?php endforeach ?>
    </select>
    <script type="application/json" class="departure-data"><?= json_encode($departureAvailability, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?></script>
</div>
