<?php
$layout_title = 'Countries';
$breadcrumbs = ['Geography', 'Provider', 'Countries'];
$scripts = ['/js/provider-countries.js'];

require __DIR__ . '/common/layout-begin.php';
?>

<div class="card">
    <div class="flex items-center justify-between">
        <form id="country-search">
            <input id="country-query" type="search" class="input w" style="--w:49.5" placeholder="Search..." aria-label="Search">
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
        <thead>
            <tr><th>Provider</th><th>Name</th><th>Country code</th></tr>
        </thead>
        <tbody><tr><td colspan="3" class="text-center">Loading...</td></tr></tbody>
    </table>
    <div class="justify-between flex mt-7">
        <div id="table-count" aria-live="polite"></div>
        <nav aria-label="Table pagination">
            <ul id="table-pagination" class="flex"></ul>
        </nav>
    </div>
</div>

<style>
    #table-pagination button {
        padding: 0.6rem 0.7rem;
        background: white;
        border: 1px solid #e5e8eb;
        cursor: pointer;
    }
    #table-pagination button[aria-current="page"] {
        color: white;
        background: #727cf5;
        border-color: #727cf5;
    }
    #table-pagination button:disabled {
        color: #aab1b8;
        cursor: default;
    }
</style>



<?php require __DIR__ . '/common/layout-end.php'; ?>
