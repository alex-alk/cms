<?php
$layout_title = 'Countries';
$breadcrumbs = ['Geography', 'Provider', 'Countries'];
require __DIR__ . '/common/layout-begin.php';
?>

<div class="card">
    <div class="flex items-center justify-between mb" style="--mb:5; gap: 12px; flex-wrap: wrap">
        <form id="country-search">
            <input id="country-query" type="search" class="input w" style="--w:49.5" placeholder="Search..." aria-label="Search">
        </form>
        <label class="flex items-center" style="gap: 8px">
            Rânduri pe pagină
            <select id="country-page-size" class="select">
                <option value="2">2</option>
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
        </label>
    </div>
    <table class="table" id="table">
        <thead class="bg-light thead-sm">
            <tr><th>Provider</th><th>Name</th><th>Country code</th></tr>
        </thead>
        <tbody><tr><td colspan="3">Se încarcă țările...</td></tr></tbody>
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

<script>
const tableBody = document.querySelector('#table tbody');
const pagination = document.getElementById('table-pagination');
const count = document.getElementById('table-count');
const search = document.getElementById('country-query');
const pageSize = document.getElementById('country-page-size');
let currentPage = 1;
let requestController;
let searchTimer;

function showTableMessage(message) {
    const row = document.createElement('tr');
    const cell = document.createElement('td');
    cell.colSpan = 3;
    cell.textContent = message;
    row.appendChild(cell);
    tableBody.replaceChildren(row);
}

function renderCountries(result) {
    currentPage = result.page;
    const rows = document.createDocumentFragment();
    for (const country of result.countries) {
        const row = document.createElement('tr');
        for (const value of [country.provider_id, country.name, country.iso2]) {
            const cell = document.createElement('td');
            cell.textContent = value ?? '';
            row.appendChild(cell);
        }
        rows.appendChild(row);
    }
    tableBody.replaceChildren(rows);
    if (!result.countries.length) showTableMessage('Nu există țări de afișat.');

    const start = (result.page - 1) * result.page_size + 1;
    count.textContent = result.total
        ? `Showing ${start} to ${start + result.countries.length - 1} of ${result.total} entries`
        : 'No entries';
    renderPagination(result.page, result.page_count);
}

function renderPagination(page, pageCount) {
    pagination.replaceChildren();

    function addButton(target, label, icon, disabled, active = false) {
        const item = document.createElement('li');
        const button = document.createElement('button');
        button.type = 'button';
        button.disabled = disabled;
        button.setAttribute('aria-label', label);
        if (active) button.setAttribute('aria-current', 'page');
        if (icon) {
            const symbol = document.createElement('i');
            symbol.className = 'fa-solid ' + icon;
            symbol.setAttribute('aria-hidden', 'true');
            button.appendChild(symbol);
        } else {
            button.textContent = target;
        }
        button.addEventListener('click', () => loadCountries(target));
        item.appendChild(button);
        pagination.appendChild(item);
    }

    addButton(1, 'First page', 'fa-angles-left', page === 1);
    addButton(page - 1, 'Previous page', 'fa-angle-left', page === 1);
    // Keep the number of visible page buttons small.
    const first = Math.max(1, Math.min(page - 2, pageCount - 4));
    const last = Math.min(pageCount, first + 4);
    for (let number = first; number <= last; number++) {
        addButton(number, 'Page ' + number, null, false, number === page);
    }
    addButton(page + 1, 'Next page', 'fa-angle-right', page === pageCount);
    addButton(pageCount, 'Last page', 'fa-angles-right', page === pageCount);
}

async function loadCountries(page = 1) {
    requestController?.abort();
    requestController = new AbortController();
    const controller = requestController;

    const params = new URLSearchParams({
        page: String(page),
        page_size: pageSize.value,
        search: search.value.trim()
    });
    
    showTableMessage('Se încarcă țările...');
    count.textContent = '';
    pagination.replaceChildren();

    try {
        const response = await fetch('/provider-countries-data?' + params, {
            headers: { Accept: 'application/json' },
            signal: controller.signal
        });
        if (!response.ok || response.redirected) throw new Error('Request failed');
        const result = await response.json();
        if (!Array.isArray(result.countries)) throw new Error('Invalid response');
        if (!controller.signal.aborted) renderCountries(result);
    } catch (error) {
        if (controller.signal.aborted) return;
        showTableMessage('Țările nu au putut fi încărcate. Încearcă din nou.');
    }
}

document.getElementById('country-search').addEventListener('submit', event => {
    event.preventDefault();
    clearTimeout(searchTimer);
    loadCountries(1);
});
search.addEventListener('input', () => {
    requestController?.abort();
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => loadCountries(1), 300);
});
pageSize.addEventListener('change', () => {
    clearTimeout(searchTimer);
    loadCountries(1);
});

loadCountries();
</script>

<?php require __DIR__ . '/common/layout-end.php'; ?>
