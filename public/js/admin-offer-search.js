(() => {
    const form = document.getElementById('admin-offer-form');
    const status = document.getElementById('admin-provider-status');
    const count = document.getElementById('admin-result-count');
    const empty = document.getElementById('admin-empty');
    const table = document.getElementById('admin-table-wrap');
    const rows = document.getElementById('admin-offer-rows');
    let active = null;
    let total = 0;
    const badges = new Map();

    function setBadge(provider, label, state) {
        let badge = badges.get(provider);
        if (!badge) {
            badge = document.createElement('span');
            badges.set(provider, badge);
            status.append(badge);
        }
        badge.className = 'admin-provider-badge ' + state;
        badge.textContent = provider.toUpperCase() + ' · ' + label;
    }

    function addOffer(offer) {
        const row = document.createElement('tr');
        row.dataset.date = offer.departure_date;
        row.dataset.price = offer.price;
        const price = Number(offer.price).toLocaleString('ro-RO', {
            minimumFractionDigits: 2, maximumFractionDigits: 2
        }) + ' ' + offer.currency;
        for (const value of [
            offer.hotel_name, offer.destination, offer.departure_city,
            offer.departure_date + ' – ' + offer.return_date, offer.provider, price
        ]) {
            const cell = document.createElement('td');
            cell.textContent = value;
            row.append(cell);
        }
        rows.append(row);
    }

    function sortRows() {
        const items = [...rows.children];
        items.sort((a, b) => a.dataset.date.localeCompare(b.dataset.date) ||
            Number(a.dataset.price) - Number(b.dataset.price));
        rows.append(...items);
    }

    if (!('EventSource' in window)) return;

    form.addEventListener('submit', event => {
        event.preventDefault();
        if (active) active.close();
        total = 0;
        badges.clear();
        rows.replaceChildren();
        status.replaceChildren();
        status.hidden = false;
        status.textContent = 'Pornim căutarea…';
        count.hidden = false;
        count.textContent = '0 oferte afișate.';
        empty.hidden = true;
        table.hidden = true;

        const params = new URLSearchParams(new FormData(form));
        params.set('search', '1');
        const pageUrl = new URL('/offer-search', window.location.origin);
        pageUrl.search = params.toString();
        history.pushState(null, '', pageUrl);
        const streamUrl = new URL('/offer-stream', window.location.origin);
        streamUrl.search = params.toString();
        const stream = new EventSource(streamUrl);
        active = stream;

        stream.addEventListener('start', event => {
            if (active !== stream) return;
            status.replaceChildren();
            for (const provider of JSON.parse(event.data).providers) {
                setBadge(provider, 'Se caută…', 'pending');
            }
        });
        stream.addEventListener('provider', event => {
            if (active !== stream) return;
            const data = JSON.parse(event.data);
            if (data.status === 'complete') {
                for (const offer of data.offers) addOffer(offer);
                total += data.count;
                sortRows();
                table.hidden = total === 0;
                count.textContent = total + ' oferte afișate.';
                setBadge(data.provider, data.count + ' oferte', 'complete');
            } else {
                setBadge(data.provider, data.status === 'timeout' ? 'Timp depășit' : 'Indisponibil', 'failed');
            }
        });
        stream.addEventListener('complete', () => {
            if (active !== stream) return;
            stream.close();
            active = null;
            if (!total) {
                empty.textContent = 'Nu există oferte care să corespundă filtrelor.';
                empty.hidden = false;
            }
        });
        stream.addEventListener('invalid', event => {
            if (active !== stream) return;
            stream.close();
            active = null;
            status.replaceChildren();
            const message = document.createElement('span');
            message.className = 'admin-provider-badge failed';
            message.textContent = JSON.parse(event.data).message;
            status.append(message);
        });
        stream.onerror = () => {
            if (active !== stream) return;
            stream.close();
            active = null;
            const message = document.createElement('span');
            message.className = 'admin-provider-badge failed';
            message.textContent = 'Flux întrerupt. Reîncearcă căutarea.';
            status.replaceChildren(message);
        };
    });
    window.addEventListener('popstate', () => window.location.reload());
    window.addEventListener('pagehide', () => active?.close());
})();
