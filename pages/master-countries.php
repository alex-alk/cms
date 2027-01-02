<?php
$layout_title = 'Master countries';
$breadcrumbs = ['Geography', 'Master', 'Countries'];
$scripts = ['/js/tables.js'];

require __DIR__ . '/common/layout-begin.php';
?>

<div class="card">
    <div class="flex items-center justify-between">
        <form>
            <input type="search" id="search" class="input" placeholder="Search...">
        </form>
        <div class="flex items-center">
            <select id="page-size" class="select mr-2">
                <option value="2">2</option>
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
            <label for="page-size">items per page
            </label>
        </div>
    </div>

    <table class="table mt-5" id="table">
        <thead>
            <tr><th>Provider</th><th>Name</th><th>Country code</th></tr>
        </thead>
        <tbody>
            <tr><td colspan="3" class="text-center">Loading...</td></tr>
        </tbody>
    </table>
</div>

<script>
// load table with data from: url, params
document.addEventListener('DOMContentLoaded', function () {
    const table = createTable(document.getElementById('table'));
    table.setUrl('/provider-countries-data');
    table.draw();

    const searchEl = document.getElementById('search');

    // todo: oare sa il las aici sau in tables.js?
    searchEl.addEventListener('input', () => {
        table.setData({search: searchEl.value.trim()});
        table.drawWithDelay();
    });
});


</script>

<style>

</style>

<?php require __DIR__ . '/common/layout-end.php'; ?>
