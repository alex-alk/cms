function createTable(table) {

    // filtrele se adauga ca parametrii din exterior
    let request_controller;
    let searchTimer;
    let pagination = null;
    let paginationContainer = null;
    const tableBody = table.querySelector('#table tbody');
    let url = null;
    let tableCount;
    let data;

    function setUrl(urlParam) {
        url = urlParam;
    }

    function setData(dataParam) {
        data = dataParam;
    }

    function renderCountries(result) {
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

        if (paginationContainer === null) {
            createPaginationContainer();
        }

        const start = (result.page - 1) * result.page_size + 1;
        tableCount.textContent = result.total
            ? `Showing ${start} to ${start + result.countries.length - 1} of ${result.total} entries`
            : 'No entries';

        renderPagination(result.page, result.page_count);
    }

    function createPaginationContainer() {
        paginationContainer = document.createElement('div');
        paginationContainer.className = 'justify-between flex mt-7';

        tableCount = document.createElement('div');
        paginationContainer.appendChild(tableCount);
    }

    function createPagination() {
        const nav = document.createElement('nav');
        pagination = document.createElement('ul');

        pagination.className = 'flex';
        pagination.id = 'table-pagination';
        nav.appendChild(pagination);

        paginationContainer.appendChild(nav);

        table.after(paginationContainer);
    }

    function renderPagination(page, pageCount) {
        if (pagination === null) {
            createPagination();
        } else {
            pagination.replaceChildren();
        }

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
            button.addEventListener('click', () => draw(target));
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

    function drawWithDelay() {
        request_controller?.abort();
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => draw(1), 300);
    }
    async function draw(page = 1) {
        request_controller?.abort();
        request_controller =  new AbortController();

        const controller = request_controller;

        const params = new URLSearchParams({
            page: page,
            page_size: 2,//page_size.value,
            //search: ''//search.value.trim()
            ...data
        });

        try {
            const response = await fetch(url + '?' + params, {
                headers: { Accept: 'application/json' },
                signal: controller.signal
            });
            if (!response.ok || response.redirected) throw new Error('Request failed');
            const result = await response.json();
            if (!Array.isArray(result.countries)) throw new Error('Invalid response');
            if (!controller.signal.aborted) renderCountries(result);
        } catch (error) {
            if (controller.signal.aborted) return;
        }
    }

    return {
        drawWithDelay,
        draw,
        setUrl,
        setData
    }
}