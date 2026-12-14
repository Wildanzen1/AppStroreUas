// Dropdown saran pencarian di navbar.
// Ketik -> muncul saran nama aplikasi. Enter / tombol cari -> halaman /search.
(function () {
    const input = document.getElementById('search-input');
    const box = document.getElementById('search-suggest');
    if (!input || !box) return;

    let timer;
    let controller;
    let active = -1;

    const items = () => box.querySelectorAll('a');
    const hide = () => box.classList.add('d-none');

    function highlight(i) {
        const list = items();
        list.forEach((el) => el.classList.remove('bg-secondary'));
        if (!list.length) return;
        active = (i + list.length) % list.length;
        list[active].classList.add('bg-secondary');
        list[active].scrollIntoView({ block: 'nearest' });
    }

    const make = (tag, cls, text) => {
        const el = document.createElement(tag);
        if (cls) el.className = cls;
        if (text) el.textContent = text;
        return el;
    };

    // foto aplikasi; kalau belum ada, ikon pencarian
    function logo(app) {
        if (!app.icon) return make('i', 'bi bi-search small text-accent');

        const img = make('img', 'rounded-2 flex-shrink-0 object-fit-cover');
        img.src = app.icon;
        img.alt = '';
        img.width = img.height = 28;
        return img;
    }

    function render(data) {
        box.replaceChildren();

        data.slice(0, 6).forEach((app) => {
            const a = make('a', 'd-flex align-items-center gap-2 px-3 py-2 text-decoration-none text-light');
            a.href = app.url;
            a.setAttribute('role', 'option');
            a.append(logo(app), make('span', 'small flex-grow-1', app.name));
            box.append(a);
        });
        if (!data.length) box.append(make('div', 'px-3 py-2 small text-muted-custom', 'No suggestions'));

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
            render(await res.json());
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
