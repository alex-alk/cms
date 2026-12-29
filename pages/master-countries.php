<?php
$layout_title = 'Master countries';
$breadcrumbs = ['Geography', 'Master', 'Countries'];
$scripts = ['/js/provider-countries.js'];

require __DIR__ . '/common/layout-begin.php';
?>

<div class="card">
    <div class="flex items-center justify-between">
        <form>
            <input type="search" class="input w" style="--w:49.5" placeholder="Search...">
        </form>

        <div class="flex items-center">
            <select id="country-page-size" class="select mr-2">
                <option value="2">2</option>
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
            <label>
                items per page
            </label>
        </div>
    </div>

    <table class="table mt-5" id="table">
        <thead class="bg-light thead-sm">
            <tr><th>Provider</th><th>Name</th><th>Country code</th></tr>
        </thead>
        <tbody>
            <tr><td colspan="3" class="text-center">Loading...</td></tr>
        </tbody>
    </table>
</div>

<script>

</script>

<?php require __DIR__ . '/common/layout-end.php'; ?>
