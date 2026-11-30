// Marketplace: filter, pagination & pencarian tanpa reload halaman.
// Hanya aktif di halaman yang punya <div id="market-results">; di halaman lain
// form pencarian di navbar bekerja normal (submit biasa).
(function () {
    const RESULTS = '#market-results';

    async function loadResults(url, push = true) {
        const box = document.querySelector(RESULTS);
        if (!box) return;

        box.style.opacity = '0.5';

        try {
            const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            const html = await res.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const fresh = doc.querySelector(RESULTS);

            if (!fresh) {
                window.location.href = url;
                return;
            }

            box.innerHTML = fresh.innerHTML;
            if (push) history.pushState({}, '', url);
        } catch (e) {
            window.location.href = url;
        } finally {
            box.style.opacity = '';
        }
    }

    // Klik pill filter / pagination
    document.addEventListener('click', (e) => {
        const a = e.target.closest(RESULTS + ' a[href]');
        if (!a || e.metaKey || e.ctrlKey || e.shiftKey || a.target === '_blank') return;

        const url = new URL(a.href);
        // hanya link yang tetap di halaman marketplace (kartu aplikasi menuju halaman lain)
        if (url.origin !== location.origin || url.pathname !== location.pathname) return;

        e.preventDefault();
        loadResults(a.href);
    });

    // Form pencarian di navbar
    document.addEventListener('submit', (e) => {
        const form = e.target.closest('#market-search');
        if (!form || !document.querySelector(RESULTS)) return; // halaman lain: submit normal

        e.preventDefault();
        const url = new URL(location.href);
        const q = form.querySelector('[name=search]').value.trim();

        q ? url.searchParams.set('search', q) : url.searchParams.delete('search');
        url.searchParams.delete('page');

        loadResults(url.toString());
    });

    // Tombol back/forward browser
    window.addEventListener('popstate', () => {
        if (document.querySelector(RESULTS)) loadResults(location.href, false);
    });
})();
