(() => {
    const form = document.getElementById('offer-form');
    const list = document.getElementById('offer-list');
    const count = document.getElementById('result-count');
    const empty = document.getElementById('empty-results');
    const inspiration = document.getElementById('inspiration');
    const results = document.getElementById('search-results');
    const status = document.getElementById('provider-status');
    const sort = form.elements.sort;
    let activeStream = null;
    let providerStates = new Map();
    let total = 0;

    function renderStatus() {
        status.replaceChildren();
        for (const [provider, state] of providerStates) {
            const badge = document.createElement('span');
            badge.className = 'provider-state ' + state.status;
            badge.textContent = provider.toUpperCase() + ' · ' + state.label;
            status.append(badge);
        }
    }

    function sortCards() {
        const cards = [...list.querySelectorAll('.result-card')];
        cards.sort((a, b) => {
            if (sort.value === 'date') {
                return a.dataset.date.localeCompare(b.dataset.date);
            }
            const difference = Number(a.dataset.price) - Number(b.dataset.price);
            return sort.value === 'price_desc' ? -difference : difference;
        });
        list.append(...cards);
    }

    function startSearch(updateUrl = true) {
        if (activeStream) activeStream.close();
        list.replaceChildren();
        total = 0;
        inspiration.hidden = true;
        results.hidden = false;
        count.hidden = false;
        count.textContent = '0 oferte găsite';
        empty.hidden = true;
        status.hidden = false;
        status.replaceChildren(document.createTextNode('Pornim căutarea…'));
        providerStates = new Map();

        const params = new URLSearchParams(new FormData(form));
        if (updateUrl) {
            const pageUrl = new URL(window.location.href);
            pageUrl.pathname = '/client-offers';
            pageUrl.search = params.toString();
            history.pushState(null, '', pageUrl);
        }
        const url = new URL(window.location.href);
        url.pathname = '/offer-stream';
        url.search = params.toString();
        const stream = new EventSource(url);
        activeStream = stream;

        stream.addEventListener('start', event => {
            if (activeStream !== stream) return;
            const data = JSON.parse(event.data);
            providerStates = new Map(data.providers.map(provider => [
                provider, {status: 'pending', label: 'Se caută…'}
            ]));
            renderStatus();
        });

        stream.addEventListener('provider', event => {
            if (activeStream !== stream) return;
            const data = JSON.parse(event.data);
            if (data.status === 'complete') {
                for (const html of data.cards) {
                    const template = document.createElement('template');
                    template.innerHTML = html.trim();
                    list.append(template.content);
                }
                total += data.count;
                providerStates.set(data.provider, {status: 'complete', label: data.count + ' oferte'});
                sortCards();
            } else {
                providerStates.set(data.provider, {
                    status: 'failed',
                    label: data.status === 'timeout' ? 'Timp depășit' : 'Indisponibil'
                });
            }
            count.textContent = total + ' oferte găsite';
            renderStatus();
        });

        stream.addEventListener('complete', () => {
            if (activeStream !== stream) return;
            stream.close();
            activeStream = null;
            empty.hidden = total > 0;
        });

        stream.addEventListener('invalid', event => {
            if (activeStream !== stream) return;
            stream.close();
            activeStream = null;
            status.replaceChildren();
            const message = document.createElement('span');
            message.className = 'provider-state failed';
            message.textContent = JSON.parse(event.data).message;
            status.append(message);
        });

        stream.onerror = () => {
            if (activeStream !== stream) return;
            stream.close();
            activeStream = null;
            const message = document.createElement('span');
            message.className = 'provider-state failed';
            message.textContent = 'Flux întrerupt. Reîncearcă căutarea.';
            status.append(message);
            empty.hidden = total > 0;
        };
    }

    if ('EventSource' in window) {
        form.addEventListener('submit', event => {
            event.preventDefault();
            startSearch();
        });
        sort.addEventListener('change', sortCards);
        document.querySelectorAll('.destination-tile').forEach(tile => {
            tile.addEventListener('click', event => {
                if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
                event.preventDefault();
                form.reset();
                form.elements.destination.value = tile.dataset.destination;
                form.elements.departure_city.value = '';
                form.elements.departure_date.value = '';
                form.elements.duration.value = '';
                form.elements.max_price.value = '';
                form.elements.board.value = '';
                sort.value = 'price';
                form.elements.destination.dispatchEvent(new Event('change', {bubbles: true}));
                startSearch();
                results.scrollIntoView({behavior: 'smooth', block: 'start'});
            });
        });
        window.addEventListener('popstate', () => window.location.reload());
        window.addEventListener('pagehide', () => activeStream?.close());
    }
})();
