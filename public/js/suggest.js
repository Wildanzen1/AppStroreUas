// Dropdown saran pencarian di navbar (logo + nama + deskripsi singkat).
// Ketik -> muncul saran. Enter / "Lihat semua hasil" -> halaman /search.
(function () {
    const input = document.getElementById('search-input');
    const box = document.getElementById('search-suggest');
    if (!input || !box) return;

    let timer;
    let controller;
    let active = -1;

    const items = () => box.querySelectorAll('.os-suggest-item');
    const hide = () => box.classList.add('d-none');

    function highlight(i) {
        const list = items();
        list.forEach((el) => el.classList.remove('active'));
        if (!list.length) return;
        active = (i + list.length) % list.length;
        list[active].classList.add('active');
        list[active].scrollIntoView({ block: 'nearest' });
    }

    const make = (tag, cls, text) => {
        const el = document.createElement(tag);
        if (cls) el.className = cls;
        if (text) el.textContent = text;
        return el;
    };

    function logo(app) {
        if (app.icon) {
            const img = make('img');
            img.src = app.icon;
            img.alt = '';
            return img;
        }
        // belum ada logo: kotak berwarna sesuai kategori (sama seperti kartu di marketplace)
        const icon = make('div', 'os-icon-box tone-' + app.tone);
        icon.append(make('i', 'bi bi-box'));
        return icon;
    }

    function render(data, q) {
        box.replaceChildren();

        data.forEach((app) => {
            const a = make('a', 'os-suggest-item');
            a.href = app.url;
            a.setAttribute('role', 'option');

            const text = make('div', 'os-suggest-text');
            text.append(
                make('div', 'os-suggest-name text-truncate', app.name),
                make('div', 'os-suggest-desc', app.short || app.category)
            );

            a.append(logo(app), text, make('i', 'bi bi-chevron-right'));
            box.append(a);
        });

        const all = make('a', 'os-suggest-item os-suggest-more',
            data.length ? 'Lihat semua hasil' : 'Tidak ada saran. Cari "' + q + '"');
        all.href = input.form.action + '?q=' + encodeURIComponent(q);
        box.append(all);

        active = -1;
        box.classList.remove('d-none');
    }

    async function load(q) {
        controller = new AbortController();
        try {
            const res = await fetch(input.dataset.suggestUrl + '?q=' + encodeURIComponent(q), {
                headers: { Accept: 'application/json' },
                signal: controller.signal,
            });
            if (!res.ok) return hide();
            render(await res.json(), q);
        } catch (e) {
            if (e.name !== 'AbortError') hide();
        }
    }

    function refresh() {
        clearTimeout(timer);
        controller?.abort();
        const q = input.value.trim();
        if (!q) return hide();
        timer = setTimeout(() => load(q), 200);
    }

    input.addEventListener('input', refresh);
    input.addEventListener('focus', refresh);

    input.addEventListener('keydown', (e) => {
        if (box.classList.contains('d-none')) return;

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            highlight(active + 1);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            highlight(active < 0 ? -1 : active - 1);
        } else if (e.key === 'Enter' && active >= 0) {
            e.preventDefault();
            window.location.href = items()[active].href;
        } else if (e.key === 'Escape') {
            e.preventDefault();
            hide();
        }
    });

    document.addEventListener('click', (e) => {
        if (!input.form.contains(e.target)) hide();
    });
})();
