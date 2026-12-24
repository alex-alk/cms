<?php
$layout_title = 'Import plecări';
$breadcrumbs = ['Products', 'Offers', 'Import plecări'];
require __DIR__ . '/common/layout-begin.php';
?>

<section class="card">
    <h4 class="card-title">Import date de plecare</h4>
    <p class="card-description">Sincronizează lista completă de plecări pentru furnizorul ales.</p>
    <hr>
    <form id="departure-import-form">
        <div class="mb-6">
            <label class="label" for="departure-provider">Touroperator</label>
            <select class="select input" id="departure-provider" name="provider" required>
                <option value="amara">Amara</option>
                <option value="tui">TUI</option>
            </select>
        </div>
        <button class="btn btn-primary" type="submit">Importă plecări</button>
        <p id="departure-import-status" role="status" aria-live="polite"></p>
    </form>
</section>
<script>
    document.getElementById('departure-import-form').addEventListener('submit', async event => {
        event.preventDefault();
        const form = event.currentTarget;
        const button = form.querySelector('button');
        const status = document.getElementById('departure-import-status');
        button.disabled = true;
        status.textContent = 'Se importă plecările…';
        try {
            const response = await fetch('/import-departures', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({
                    provider: form.elements.provider.value,
                    csrf: <?= json_encode(csrf_token()) ?>
                })
            });
            const data = await response.json();
            if (!response.ok || !data.response) throw new Error(data.message || 'Importul nu a reușit.');
            status.textContent = 'Import finalizat. ' + data.count + ' plecări salvate.';
        } catch (error) {
            status.textContent = error.message || 'Importul nu a reușit.';
        } finally {
            button.disabled = false;
        }
    });
</script>
<?php require __DIR__ . '/common/layout-end.php'; ?>
