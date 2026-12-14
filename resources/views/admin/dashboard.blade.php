<x-admin-layout title="Admin Dashboard">
    <div class="mb-4">
        <h1 class="section-title fs-2 mb-1">Admin dashboard</h1>
        <p class="text-muted-custom small mb-0">Manage apps and categories.</p>
    </div>

    <div class="row g-3 mb-5">
        @foreach([
            ['Users', $totalUsers, 'bi-people'],
            ['Applications', $totalApplications, 'bi-grid'],
            ['Categories', $totalCategories, 'bi-tags'],
            ['Downloads', $totalDownloads, 'bi-download'],
        ] as [$label, $value, $icon])
            <div class="col-6 col-md-3">
                <div class="card os-card p-3">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi {{ $icon }} text-accent"></i>
                        <div class="os-meta-label">{{ $label }}</div>
                    </div>
                    <div class="fs-3 fw-bold text-accent">{{ number_format($value) }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <section>
        <h2 class="section-title fs-4 mb-3">Applications</h2>
        <div class="card os-card p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <form method="GET" action="{{ route('admin.dashboard') }}" class="os-form flex-grow-1" style="max-width:340px">
                    <input type="search" name="q" value="{{ request('q') }}" class="form-control"
                           placeholder="Search apps..." aria-label="Search apps">
                </form>
                <button type="button" class="btn btn-sm btn-accent" id="toggle-app-form">Add app</button>
            </div>

            <div class="table-responsive scroll-box">
                <table class="table table-dark table-borderless align-middle mb-0">
                    <thead><tr class="text-muted-custom small text-uppercase"><th>App</th><th>Category</th><th>Version</th><th>Action</th></tr></thead>
                    <tbody>
                        @forelse($applications as $app)
                            <tr>
                                <td class="py-3">
                                    <div class="d-flex align-items-center gap-2">
                                        @if($app->cover_image)
                                            <img src="{{ asset('storage/'.$app->cover_image) }}" alt="" class="rounded-3 flex-shrink-0 object-fit-cover" style="width:40px;height:40px;">
                                        @else
                                            <div class="os-icon-box tone-teal" style="width:40px;height:40px;font-size:1.1rem"><i class="bi bi-box"></i></div>
                                        @endif
                                        <strong class="small">{{ $app->name }}</strong>
                                        @if($app->status === 'draft') <span class="badge text-bg-secondary">Draft</span> @endif
                                    </div>
                                </td>
                                <td class="py-3 text-muted-custom small">{{ $app->category->name ?? '-' }}</td>
                                <td class="py-3 text-muted-custom small">v{{ $app->version }}</td>
                                <td class="py-3">
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.applications.edit', $app) }}" class="btn btn-sm btn-outline-accent">Edit</a>
                                        <button type="button" class="btn btn-sm btn-outline-accent"
                                                data-bs-toggle="modal" data-bs-target="#deleteModal"
                                                data-delete-name="{{ $app->name }}"
                                                data-delete-url="{{ route('admin.applications.destroy', $app) }}">Remove</button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-4 text-center text-muted-custom small">No apps found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Form tambah aplikasi, tetap dikirim ke admin.applications.store --}}
            <div id="app-form-panel" class="{{ $errors->any() ? '' : 'd-none' }} mt-4 border-top border-secondary pt-4">
                @if($errors->any())
                    <div class="alert alert-danger border-0">Please fix the highlighted fields. Selected files need to be chosen again.</div>
                @endif
                <form method="POST" action="{{ route('admin.applications.store') }}" enctype="multipart/form-data" class="os-form">
                    @csrf
                    @php
                        $newApp = new \App\Models\Application(['version' => '1.0.0', 'platform' => 'Windows', 'status' => 'published']);
                        $categories = \App\Models\Category::orderBy('name')->get();
                        $platforms = \App\Http\Controllers\Admin\ApplicationController::PLATFORMS;
                    @endphp
                    @include('admin.applications._fields', ['application' => $newApp])
                    <button type="submit" class="btn btn-accent rounded-pill px-4 mt-3">Add application</button>
                    <button type="button" class="btn btn-outline-accent rounded-pill px-4 mt-3" id="cancel-app-form">Cancel</button>
                </form>
            </div>
        </div>
    </section>

    <section class="mt-5">
        <h2 class="section-title fs-4 mb-3">Requested apps</h2>
        <div class="card os-card p-4">
            <div class="scroll-box">
                @forelse($appRequests as $item)
                    <div class="review-item d-flex flex-wrap justify-content-between align-items-center gap-3 py-3">
                        <div><strong class="small">{{ $item->name }}</strong><p class="small text-muted-custom mb-0">{{ $item->details }} · {{ $item->user->name ?? 'User' }}</p></div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge {{ $item->status === 'approved' ? 'text-bg-success' : ($item->status === 'rejected' ? 'text-bg-danger' : 'text-bg-secondary') }}">{{ ucfirst($item->status) }}</span>
                            @if($item->status === 'pending')
                                @foreach(['approved'=>'Approve','rejected'=>'Reject'] as $status=>$label)
                                    <form method="POST" action="{{ route('admin.requests.update', $item) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="{{ $status }}">
                                        <button class="btn btn-sm btn-outline-accent">{{ $label }}</button>
                                    </form>
                                @endforeach
                            @else
                                <form method="POST" action="{{ route('admin.requests.update', $item) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="pending">
                                    <button class="btn btn-sm btn-outline-accent">Reopen</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-muted-custom small mb-0">No requested apps yet.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="mt-5">
        <h2 class="section-title fs-4 mb-3">Featured apps</h2>
        <div class="card os-card p-4">
            <p class="text-muted-custom small mb-3">Choose apps for Popular, Updated, and Recently Added.</p>
            <form method="POST" action="{{ route('admin.featured.update') }}">
                @csrf @method('PATCH')
                <div class="scroll-box">
                    @foreach($allApps as $item)
                        <div class="review-item d-flex flex-wrap justify-content-between align-items-center gap-3 py-3">
                            <div><strong class="small">{{ $item->name }}</strong><p class="small text-muted-custom mb-0">{{ $item->category->name ?? '' }}</p></div>
                            <div class="d-flex gap-3">
                                @foreach(['popular'=>'Popular','updated'=>'Updated','recent'=>'Recent'] as $key=>$label)
                                    <label class="form-check-label small">
                                        <input class="form-check-input" type="checkbox" name="{{ $key }}[]" value="{{ $item->id }}"
                                            {{ $featured && is_array($featured->{$key}) && in_array($item->id, $featured->{$key}) ? 'checked' : '' }}>
                                        {{ $label }}
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
                <button type="submit" class="btn btn-accent rounded-pill px-4 mt-3">Save featured apps</button>
            </form>
        </div>
    </section>

    <script>
        (function () {
            const panel = document.getElementById('app-form-panel');
            document.getElementById('toggle-app-form').addEventListener('click', () => {
                panel.classList.remove('d-none');
                panel.scrollIntoView({ behavior: 'smooth' });
            });
            document.getElementById('cancel-app-form').addEventListener('click', () => panel.classList.add('d-none'));
        })();
    </script>
</x-admin-layout>
