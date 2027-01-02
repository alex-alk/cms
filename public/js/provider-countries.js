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
    cell.colSpan = 4;
    cell.textContent = message;
    row.appendChild(cell);
    tableBody.replaceChildren(row);
}

function renderCountries(result) {
    currentPage = result.page;
    const rows = document.createDocumentFragment();
    for (const country of result.countries) {
        const row = document.createElement('tr');
        for (const value of [country.provider_id, country.name, country.iso2, country.master_country_name]) {
            const cell = document.createElement('td');
            cell.textContent = value ?? '—';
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
