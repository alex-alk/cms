(() => {
    document.querySelectorAll('.departure-picker').forEach(picker => {
        const form = document.getElementById(picker.dataset.form);
        const select = picker.querySelector('.departure-date-select');
        const rows = JSON.parse(picker.querySelector('.departure-data').textContent);
        const destination = form.elements.destination;
        const city = form.elements.departure_city;
        const duration = form.elements.duration;
        const label = picker.querySelector('.departure-date-label');
        const button = document.createElement('button');
        const calendar = document.createElement('div');
        const formatter = new Intl.DateTimeFormat('ro-RO', {month: 'long', year: 'numeric', timeZone: 'UTC'});
        const dateFormatter = new Intl.DateTimeFormat('ro-RO', {day: 'numeric', month: 'long', year: 'numeric', timeZone: 'UTC'});
        let month = '';
        let dates = new Set();
        let months = [];

        button.type = 'button';
        button.className = 'departure-date-button';
        button.id = 'departure-date-button';
        button.setAttribute('aria-haspopup', 'dialog');
        button.setAttribute('aria-expanded', 'false');
        button.setAttribute('aria-controls', 'departure-calendar');
        label.htmlFor = button.id;
        calendar.id = 'departure-calendar';
        calendar.className = 'departure-calendar';
        calendar.setAttribute('role', 'dialog');
        calendar.setAttribute('aria-label', 'Alege data plecării');
        calendar.hidden = true;
        select.hidden = true;
        select.after(button, calendar);

        function parseDate(value) {
            return new Date(value + 'T00:00:00Z');
        }

        function matchingRows() {
            return rows.filter(row => (!destination.value || row.arrival_city === destination.value) &&
                (!city.value || row.departure_city === city.value));
        }

        function closeCalendar() {
            calendar.hidden = true;
            button.setAttribute('aria-expanded', 'false');
        }

        function updateChoices() {
            const matching = matchingRows();
            dates = new Set(matching.map(row => row.departure_date));
            const oldDate = select.value;
            select.replaceChildren(new Option('Orice dată', ''));
            [...dates].sort().forEach(date => select.add(new Option(date, date)));
            select.value = dates.has(oldDate) ? oldDate : '';
            const oldDuration = duration.value;
            const nights = [...new Set(matching.filter(row => !select.value || row.departure_date === select.value)
                .map(row => Number(row.nights)))].sort((a, b) => a - b);
            duration.replaceChildren(new Option('Orice durată', ''));
            nights.forEach(n => duration.add(new Option(n + ' nopți', String(n))));
            duration.value = nights.map(String).includes(oldDuration) ? oldDuration : '';
            months = [...new Set([...dates].map(date => date.slice(0, 7)))].sort();
            button.disabled = dates.size === 0;
            button.textContent = select.value ? dateFormatter.format(parseDate(select.value)) :
                dates.size ? 'Orice dată' : 'Nicio dată disponibilă';
            if (!calendar.hidden) {
                if (!months.includes(month)) month = months[0] || '';
                renderCalendar();
            }
        }

        function renderCalendar() {
            calendar.replaceChildren();
            if (!month) return;
            const index = months.indexOf(month);
            const header = document.createElement('div');
            header.className = 'calendar-header';
            const previous = document.createElement('button');
            const next = document.createElement('button');
            const title = document.createElement('strong');
            previous.type = next.type = 'button';
            previous.textContent = '‹';
            next.textContent = '›';
            previous.setAttribute('aria-label', 'Luna anterioară cu plecări');
            next.setAttribute('aria-label', 'Luna următoare cu plecări');
            previous.disabled = index <= 0;
            next.disabled = index >= months.length - 1;
            title.textContent = formatter.format(parseDate(month + '-01'));
            previous.onclick = () => {
                month = months[index - 1];
                renderCalendar();
                calendar.querySelector('.calendar-header button:not(:disabled)')?.focus();
            };
            next.onclick = () => {
                month = months[index + 1];
                renderCalendar();
                const buttons = calendar.querySelectorAll('.calendar-header button');
                (buttons[1].disabled ? buttons[0] : buttons[1]).focus();
            };
            header.append(previous, title, next);
            calendar.append(header);

            const grid = document.createElement('div');
            grid.className = 'calendar-grid';
            for (const day of ['Lu', 'Ma', 'Mi', 'Jo', 'Vi', 'Sâ', 'Du']) {
                const heading = document.createElement('span');
                heading.className = 'calendar-weekday';
                heading.textContent = day;
                grid.append(heading);
            }
            const first = parseDate(month + '-01');
            const offset = (first.getUTCDay() + 6) % 7;
            const lastDay = new Date(Date.UTC(first.getUTCFullYear(), first.getUTCMonth() + 1, 0)).getUTCDate();
            for (let i = 0; i < offset; i++) grid.append(document.createElement('span'));
            for (let day = 1; day <= lastDay; day++) {
                const value = month + '-' + String(day).padStart(2, '0');
                const cell = document.createElement('button');
                cell.type = 'button';
                cell.textContent = String(day);
                cell.disabled = !dates.has(value);
                cell.className = value === select.value ? 'calendar-selected' : '';
                cell.setAttribute('aria-label', dateFormatter.format(parseDate(value)));
                cell.onclick = () => {
                    select.value = value;
                    select.dispatchEvent(new Event('change', {bubbles: true}));
                    closeCalendar();
                    button.focus();
                };
                grid.append(cell);
            }
            calendar.append(grid);
            const clear = document.createElement('button');
            clear.type = 'button';
            clear.className = 'calendar-clear';
            clear.textContent = 'Orice dată';
            clear.onclick = () => {
                select.value = '';
                select.dispatchEvent(new Event('change', {bubbles: true}));
                closeCalendar();
                button.focus();
            };
            calendar.append(clear);
        }

        button.addEventListener('click', () => {
            if (!calendar.hidden) {
                closeCalendar();
                return;
            }
            month = select.value.slice(0, 7) || months[0] || '';
            calendar.hidden = false;
            button.setAttribute('aria-expanded', 'true');
            renderCalendar();
            calendar.querySelector('.calendar-selected:not(:disabled), .calendar-grid button:not(:disabled)')?.focus();
        });
        picker.addEventListener('keydown', event => {
            if (event.key === 'Escape' && !calendar.hidden) {
                closeCalendar();
                button.focus();
            }
        });
        document.addEventListener('click', event => {
            // Calea evenimentului rămâne validă când butoanele sunt recreate.
            if (!event.composedPath().includes(picker)) closeCalendar();
        });
        destination.addEventListener('change', updateChoices);
        city.addEventListener('change', updateChoices);
        select.addEventListener('change', updateChoices);
        form.addEventListener('reset', () => setTimeout(updateChoices, 0));
        updateChoices();
    });
})();
