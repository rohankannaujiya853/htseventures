<script src="{{ ASSET('dist/js/feather.min.js') }}"></script>
<script>
    document.querySelectorAll('[data-hx-toggle]').forEach(function (button) {
        button.addEventListener('click', function () {
            button.parentElement.classList.toggle('open');
        });
    });
    var menuBtn = document.getElementById('hxMenuBtn');
    var backdrop = document.getElementById('hxBackdrop');
    function closeMenu() { document.body.classList.remove('hx-open'); }
    if (menuBtn) {
        menuBtn.addEventListener('click', function () {
            document.body.classList.toggle('hx-open');
        });
    }
    if (backdrop) {
        backdrop.addEventListener('click', closeMenu);
    }
    document.querySelectorAll('.hx-side a').forEach(function (link) {
        link.addEventListener('click', closeMenu);
    });
    document.querySelectorAll('.hx-content table').forEach(function (table) {
        if (!table.closest('.table-responsive')) {
            var wrap = document.createElement('div');
            wrap.className = 'table-responsive';
            table.parentNode.insertBefore(wrap, table);
            wrap.appendChild(table);
        }
    });
    document.querySelectorAll('.hx-content table').forEach(function (table) {
        if (table.closest('.hx-list') || table.classList.contains('hx-table') || table.closest('.modal')) return;
        var rows = Array.prototype.filter.call(table.querySelectorAll('tbody tr'), function (tr) {
            var cells = tr.querySelectorAll('td');
            return cells.length > 1 || (cells.length === 1 && cells[0].colSpan < 2);
        });
        if (!rows.length) return;
        var host = table.closest('.table-responsive') || table;
        var box = document.createElement('div');
        box.className = 'hx-list';
        host.parentNode.insertBefore(box, host);
        box.appendChild(host);

        function textOf(tr) {
            var copy = tr.cloneNode(true);
            copy.querySelectorAll('select').forEach(function (select) {
                var chosen = select.options[select.selectedIndex];
                select.replaceWith(document.createTextNode(chosen ? chosen.text : ''));
            });
            copy.querySelectorAll('button, a.btn, textarea').forEach(function (el) { el.remove(); });
            copy.querySelectorAll('input').forEach(function (input) {
                if (input.type === 'hidden') input.remove();
                else input.replaceWith(document.createTextNode(input.value || ''));
            });
            return copy.innerText.replace(/\s+/g, ' ').trim();
        }
        var statuses = [
            { label: 'Active', tone: '#157a3a', test: function (t) { return /\bactive\b/i.test(t) && !/\binactive\b/i.test(t); } },
            { label: 'Inactive', tone: '#e11d48', test: function (t) { return /\binactive\b/i.test(t); } },
            { label: 'Pending', tone: '#d97706', test: function (t) { return /\bpending\b/i.test(t); } },
            { label: 'Approved', tone: '#0f766e', test: function (t) { return /\b(approved|complete|dispatched)\b/i.test(t); } },
            { label: 'Rejected', tone: '#9f1239', test: function (t) { return /\b(rejected|cancelled|canceled)\b/i.test(t); } }
        ];
        var filters = [{ key: 'all', label: 'Total', tone: '#2563eb', test: function () { return true; } }];
        statuses.forEach(function (item) {
            if (filters.length >= 4) return;
            if (rows.some(function (tr) { return item.test(textOf(tr)); })) filters.push(item);
        });
        if (filters.length < 4) {
            var headers = Array.prototype.map.call(table.querySelectorAll('thead th'), function (th) { return th.innerText.trim().toLowerCase(); });
            var best = null;
            headers.forEach(function (header, index) {
                if (/action|detail|password|email|phone|aadhaar|pan|account|message|address|screenshot|question/.test(header)) return;
                var counts = {};
                rows.forEach(function (tr) {
                    var cell = tr.children[index];
                    if (!cell) return;
                    var value = cell.innerText.replace(/\s+/g, ' ').trim();
                    if (!value || value.length > 24 || value === '-' || value === '—') return;
                    counts[value] = (counts[value] || 0) + 1;
                });
                var keys = Object.keys(counts).filter(function (key) { return counts[key] >= 2 && counts[key] < rows.length; });
                keys.sort(function (a, b) { return counts[b] - counts[a]; });
                if (keys.length >= 1 && keys.length <= 8 && (!best || keys.length < best.keys.length)) best = { index: index, keys: keys };
            });
            if (best) {
                best.keys.slice(0, 4 - filters.length).forEach(function (value) {
                    filters.push({
                        key: 'col-' + best.index + '-' + value,
                        label: value,
                        tone: '#7c3aed',
                        test: function (t, tr) {
                            var cell = tr.children[best.index];
                            return cell && cell.innerText.replace(/\s+/g, ' ').trim() === value;
                        }
                    });
                });
            }
        }
        if (filters.length < 4 && rows.some(function (tr) { return /\bDec\b/i.test(textOf(tr)) && /2026/.test(textOf(tr)); })) {
            filters.push({ label: 'This month', tone: '#2563eb', test: function (t) { return /\bDec\b/i.test(t) && /2026/.test(t); } });
        }
        filters = filters.slice(0, 4);

        var cards = document.createElement('div');
        cards.className = 'hx-list-cards';
        var pageTotal = 0;
        var pageNote = document.querySelector('.hx-content');
        var pageMatch = pageNote ? pageNote.innerText.match(/of\s+([\d,]+)\s+results/i) : null;
        if (pageMatch && document.querySelectorAll('.hx-content table').length === 1) pageTotal = parseInt(pageMatch[1].replace(/,/g, ''), 10);
        filters.forEach(function (filter, index) {
            var count = rows.filter(function (tr) { return filter.test(textOf(tr), tr); }).length;
            var card = document.createElement('button');
            card.type = 'button';
            card.className = 'hx-list-card' + (index === 0 ? ' is-on' : '');
            card.style.setProperty('--tone', filter.tone);
            card.innerHTML = '<span></span><b></b>';
            card.querySelector('span').textContent = filter.label;
            card.querySelector('b').textContent = String(index === 0 && pageTotal > rows.length ? pageTotal : count);
            if (index === 0 && pageTotal > rows.length) {
                var note = document.createElement('small');
                note.textContent = rows.length + ' on this page';
                card.appendChild(note);
            }
            card.addEventListener('click', function () {
                cards.querySelectorAll('.hx-list-card').forEach(function (item) { item.classList.remove('is-on'); });
                card.classList.add('is-on');
                apply(filter);
            });
            filter.button = card;
            cards.appendChild(card);
        });
        var bar = document.createElement('div');
        bar.className = 'hx-list-bar';
        var countLabel = document.createElement('strong');
        countLabel.className = 'hx-list-count';
        var search = document.createElement('input');
        search.className = 'hx-list-search';
        search.placeholder = 'Search this list';
        bar.appendChild(countLabel);
        bar.appendChild(search);
        box.insertBefore(bar, host);
        box.insertBefore(cards, bar);

        var current = filters[0];
        function apply(filter) {
            current = filter;
            var query = search.value.trim().toLowerCase();
            var shown = 0;
            rows.forEach(function (tr) {
                var text = textOf(tr);
                var visible = filter.test(text, tr) && (!query || text.toLowerCase().indexOf(query) !== -1);
                tr.style.display = visible ? '' : 'none';
                if (visible) shown++;
            });
            countLabel.textContent = 'Showing ' + shown + ' of ' + rows.length;
        }
        search.addEventListener('input', function () { apply(current); });
        apply(filters[0]);
    });
    document.querySelectorAll('.hx-content h1, .hx-content h2, .hx-content h3').forEach(function (heading) {
        if (heading.closest('.hx-list, .modal, .hx-dash, .hx-page-head, table')) return;
        heading.classList.remove('text-center');
        var search = null;
        var oldSearch = null;
        var el = heading;
        while (el && !el.classList.contains('hx-content')) {
            var sib = el.nextElementSibling;
            while (sib) {
                if (sib.matches && sib.matches('h1, h2, h3')) break;
                if (!search) search = sib.classList && sib.classList.contains('hx-list-search') ? sib : (sib.querySelector ? sib.querySelector('.hx-list-search') : null);
                if (!oldSearch && sib.querySelector) oldSearch = sib.querySelector('#tableSearch, .form-inline input[type="text"]');
                sib = sib.nextElementSibling;
            }
            el = el.parentElement;
        }
        if (oldSearch) {
            var oldWrap = oldSearch.closest('.form-inline') || oldSearch.parentElement;
            if (oldWrap) oldWrap.style.display = 'none';
        }
        var row = heading.parentElement;
        var bar = row && row.classList.contains('d-flex') ? row : null;
        if (!bar) {
            bar = document.createElement('div');
            heading.parentNode.insertBefore(bar, heading);
            bar.appendChild(heading);
        }
        bar.classList.add('hx-page-head');
        if (search && !bar.contains(search)) bar.appendChild(search);
        var parent = bar.parentElement;
        if (parent && parent.childElementCount === 1 && parent.tagName !== 'BODY' && !parent.classList.contains('hx-content') && !parent.classList.contains('container')) {
            parent.replaceWith(bar);
        }
        if (bar.parentElement && bar.parentElement.tagName === 'CENTER') bar.parentElement.replaceWith(bar);
    });
    if (window.feather) {
        feather.replace();
    }
</script>
