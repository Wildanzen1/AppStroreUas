<x-store-layout title="Search">
    @php
        $q = request('q', '');
        $platforms = $platforms ?? ['Windows', 'Linux', 'Android', 'macOS'];
    @endphp

    <div class="container my-5">
        <form class="mx-auto position-relative mb-4" style="max-width:640px;" action="{{ route('search') }}" method="GET" id="search-page-form">
            <div class="d-flex">
                <input class="form-control me-2" id="page-search" name="q" type="search" value="{{ $q }}" autocomplete="off"
                       placeholder="Search apps..." aria-label="Search apps">
                <button class="btn btn-outline-accent" type="submit" aria-label="Search"><i class="bi bi-search"></i></button>
            </div>
            <div class="search-suggestions d-none" id="page-suggestions"></div>
        </form>

        <div class="row g-4">
            <aside class="col-lg-3">
                <div class="card os-card p-4">
                    <h5 class="fw-bold mb-4">Filters</h5>
                    <div class="mb-4">
                        <h6 class="fw-bold text-accent small text-uppercase mb-3">Category</h6>
                        @foreach($categories as $cat)
                            <div class="form-check mb-2">
                                <input class="form-check-input filter-check" type="checkbox" data-filter="category"
                                       value="{{ $cat->name }}" id="cat-{{ $cat->id }}" @checked(request('category') === $cat->name)>
                                <label class="form-check-label small text-muted-custom" for="cat-{{ $cat->id }}">{{ $cat->name }}</label>
                            </div>
                        @endforeach
                    </div>
                    <div class="mb-4">
                        <h6 class="fw-bold text-accent small text-uppercase mb-3">Platform</h6>
                        @foreach($platforms as $platform)
                            <div class="form-check mb-2">
                                <input class="form-check-input filter-check" type="checkbox" data-filter="platform"
                                       value="{{ $platform }}" id="plat-{{ $loop->index }}">
                                <label class="form-check-label small text-muted-custom" for="plat-{{ $loop->index }}">{{ $platform }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </aside>

            <div class="col-lg-9">
                <h1 class="section-title fs-3 mb-1" id="search-title">Search for "{{ $q }}"</h1>
                <p class="text-muted-custom small mb-4" id="search-count">{{ $apps->count() }} results</p>
                <div id="search-results"></div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const apps = @js($apps);
            const base = @js(url('/applications'));
            const input = document.getElementById('page-search');
            const suggestions = document.getElementById('page-suggestions');
            const results = document.getElementById('search-results');

            const el = (tag, cls, text) => {
                const node = document.createElement(tag);
                if (cls) node.className = cls;
                if (text) node.textContent = text;
                return node;
            };
            const url = (app) => `${base}/${encodeURIComponent(app.slug)}`;
            const checked = (name) => [...document.querySelectorAll(`input[data-filter="${name}"]:checked`)].map(e => e.value);
            const matchName = (app, needle) => app.name.toLowerCase().includes(needle);

            function card(app) {
                let logo;
                if (app.icon) {
                    logo = el('img', 'rounded-3 flex-shrink-0 object-fit-cover');
                    logo.src = app.icon;
                    logo.alt = '';
                } else {
                    logo = el('div', 'os-icon-box tone-' + app.tone);
                    logo.append(el('i', 'bi bi-box'));
                }
                logo.style.width = logo.style.height = '44px';
                logo.style.fontSize = '1.2rem';

                const title = el('div');
                const category = el('span', 'text-muted-custom', app.category);
                category.style.fontSize = '.78rem';
                title.append(el('h6', 'card-title mb-0 fw-bold', app.name), category);

                const head = el('div', 'd-flex align-items-center gap-3 mb-3');
                head.append(logo, title);

                const box = el('div', 'card h-100 app-card p-3');
                box.append(head, el('p', 'card-text small text-muted-custom mb-0', app.short));

                const link = el('a', 'app-card-link');
                link.href = url(app);
                link.append(box);

                const col = el('div', 'col');
                col.append(link);
                return col;
            }

            function render() {
                const needle = input.value.trim().toLowerCase();
                const cats = checked('category');
                const platforms = checked('platform');
                const list = apps.filter(a =>
                    (!needle || matchName(a, needle)) &&
                    (!cats.length || cats.includes(a.category)) &&
                    (!platforms.length || platforms.includes(a.platform)));

                document.getElementById('search-title').textContent = `Search for "${needle || 'all apps'}"`;
                document.getElementById('search-count').textContent = `${list.length} ${list.length === 1 ? 'result' : 'results'}`;

                if (!list.length) {
                    results.replaceChildren(el('p', 'text-muted-custom small mb-0', 'No apps match your search.'));
                    return;
                }
                const grid = el('div', 'row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3');
                grid.append(...list.map(card));
                results.replaceChildren(grid);
            }

            function thumb(app) {
                if (!app.icon) return el('i', 'bi bi-search small text-accent');

                const img = el('img', 'rounded-2 flex-shrink-0 object-fit-cover');
                img.src = app.icon;
                img.alt = '';
                img.width = img.height = 28;
                return img;
            }

            function renderSuggestions() {
                const needle = input.value.trim().toLowerCase();
                if (!needle) return suggestions.classList.add('d-none');

                const matches = apps.filter(a => matchName(a, needle)).slice(0, 6);
                suggestions.replaceChildren(...matches.map(a => {
                    const link = el('a', 'd-flex align-items-center gap-2 px-3 py-2 text-decoration-none text-light');
                    link.href = url(a);
                    link.append(thumb(a), el('span', 'small flex-grow-1', a.name));
                    return link;
                }));
                if (!matches.length) suggestions.append(el('div', 'px-3 py-2 small text-muted-custom', 'No suggestions'));
                suggestions.classList.remove('d-none');
            }

            input.addEventListener('input', renderSuggestions);
            document.querySelectorAll('.filter-check').forEach(box => box.addEventListener('change', render));
            document.getElementById('search-page-form').addEventListener('submit', (e) => {
                e.preventDefault();
                render();
                suggestions.classList.add('d-none');
            });
            document.addEventListener('click', (e) => {
                if (!e.target.closest('#search-page-form')) suggestions.classList.add('d-none');
            });
            render();
        })();
    </script>
</x-store-layout>
