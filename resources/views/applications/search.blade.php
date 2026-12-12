<x-store-layout>
<div class="container my-4">
  <div class="row g-4">
    <aside class="col-md-3">
      <h6>Category</h6>
      <select id="f-category" class="form-select mb-3">
        <option value="">All categories</option>
        @foreach ($categories as $category)
          <option>{{ $category->name }}</option>
        @endforeach
      </select>
      <h6>Platform</h6>
      <select id="f-platform" class="form-select">
        <option value="">All platforms</option>
        @foreach ($apps->pluck('platform')->filter()->unique() as $platform)
          <option>{{ $platform }}</option>
        @endforeach
      </select>
    </aside>
    <section class="col-md-9">
      <input id="live-search" type="search" class="form-control mb-3"
             placeholder="Search apps..." value="{{ request('q') }}">
      <p id="result-count" class="text-secondary"></p>
      <div id="results" class="row g-3"></div>
    </section>
  </div>
</div>

<script>
(() => {
  const apps = @js($apps);
  const base = @js(url('/applications'));
  const $ = id => document.getElementById(id);

  const el = (tag, cls, text) => {
    const node = document.createElement(tag);
    node.className = cls;
    if (text) node.textContent = text;
    return node;
  };

  function draw() {
    const q = $('live-search').value.trim().toLowerCase();
    const cat = $('f-category').value;
    const platform = $('f-platform').value;

    const found = apps.filter(a =>
      (!q || a.name.toLowerCase().includes(q)) &&
      (!cat || a.category === cat) &&
      (!platform || a.platform === platform));

    $('result-count').textContent = found.length ? `${found.length} apps` : 'No apps found';
    $('results').replaceChildren(...found.map(a => {
      const col = el('div', 'col-sm-6 col-lg-4');
      const card = el('a', 'card h-100 p-3 text-decoration-none');
      card.href = `${base}/${encodeURIComponent(a.slug)}`;
      let logo;
      if (a.icon) {
        logo = el('img', 'rounded-3 flex-shrink-0 object-fit-cover');
        logo.src = a.icon;
        logo.alt = '';
        logo.style.width = logo.style.height = '52px';
      } else {
        logo = el('div', `os-icon-box tone-${a.tone}`);
        logo.append(el('i', 'bi bi-box'));
      }
      const title = el('div', '');
      title.append(el('h6', 'mb-1', a.name), el('small', 'text-secondary', a.category));
      const head = el('div', 'd-flex align-items-center gap-3');
      head.append(logo, title);
      card.append(head, el('p', 'mb-0 mt-2', a.short));
      col.append(card);
      return col;
    }));
  }

  ['live-search', 'f-category', 'f-platform'].forEach(id => $(id).addEventListener('input', draw));
  draw();
})();
</script>
</x-store-layout>