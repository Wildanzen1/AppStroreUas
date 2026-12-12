<x-admin-layout title="Admin Dashboard">
    @php
        $tone = fn ($name) => match ($name) {
            'Developer' => 'teal',
            'Productivity' => 'violet',
            'Multimedia' => 'rose',
            'Graphics & Design' => 'amber',
            'Security' => 'green',
            default => 'blue',
        };
        $filtering = request()->filled('q') || request()->filled('status');
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h1 class="section-title fs-2 mb-1">Admin dashboard</h1>
            <p class="text-muted-custom small mb-0">Add, edit, and remove the apps in your store.</p>
        </div>
        <a href="{{ route('admin.applications.create') }}" class="btn btn-accent rounded-pill px-4">
            <i class="bi bi-plus-lg me-1"></i>Add app
        </a>
    </div>

    <div class="row g-3 mb-5">
        @foreach([
            ['Users', $totalUsers],
            ['Applications', $totalApplications],
            ['Published', $publishedApplications],
            ['Drafts', $draftApplications],
            ['Categories', $totalCategories],
            ['Downloads', $totalDownloads],
        ] as [$label, $value])
            <div class="col-6 col-md-4 col-lg-2">
                <div class="card os-card p-3 h-100">
                    <div class="os-meta-label">{{ $label }}</div>
                    <div class="fs-3 fw-bold text-accent">{{ number_format($value) }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <section>
        <h2 class="section-title fs-4 mb-3">Applications</h2>
        <div class="card os-card os-panel p-3 p-md-4">
            <form method="GET" action="{{ route('admin.dashboard') }}" class="os-form row g-2 mb-3">
                <div class="col-12 col-md">
                    <input type="search" name="q" value="{{ request('q') }}" class="form-control"
                           placeholder="Search apps..." aria-label="Search apps">
                </div>
                <div class="col-8 col-md-3">
                    <select name="status" class="form-select" aria-label="Filter by status">
                        <option value="">All statuses</option>
                        <option value="published" @selected(request('status') === 'published')>Published</option>
                        <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                    </select>
                </div>
                <div class="col-4 col-md-auto">
                    <button type="submit" class="btn btn-outline-accent w-100">Filter</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table os-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>App</th><th>Category</th><th>Version</th><th>Downloads</th><th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($applications as $app)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if($app->cover_image)
                                            <img src="{{ asset('storage/'.$app->cover_image) }}" alt=""
                                                 class="rounded-3 flex-shrink-0 object-fit-cover" style="width:44px;height:44px;">
                                        @else
                                            <div class="os-icon-box os-icon-sm tone-{{ $tone($app->category->name ?? '') }}">
                                                <i class="bi bi-box"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-bold small">{{ $app->name }}</div>
                                            <div class="text-muted-custom" style="font-size:.75rem">
                                                {{ $app->developer ?: 'Unknown developer' }} · {{ $app->platform }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-muted-custom small">{{ $app->category->name ?? '-' }}</td>
                                <td class="text-muted-custom small">v{{ $app->version }}</td>
                                <td class="text-muted-custom small">{{ number_format($app->downloads_count) }}</td>
                                <td>
                                    <span class="badge rounded-pill {{ $app->status === 'published' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                        {{ ucfirst($app->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-end gap-2">
                                        @if($app->status === 'published')
                                            <a href="{{ route('applications.show', $app->slug) }}" class="btn btn-sm btn-outline-secondary"
                                               title="View in store" aria-label="View {{ $app->name }} in store">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        @endif
                                        <a href="{{ route('admin.applications.edit', $app) }}" class="btn btn-sm btn-outline-accent"
                                           title="Edit" aria-label="Edit {{ $app->name }}">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal" data-bs-target="#deleteModal"
                                                data-delete-name="{{ $app->name }}"
                                                data-delete-url="{{ route('admin.applications.destroy', $app) }}"
                                                title="Delete" aria-label="Delete {{ $app->name }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted-custom small py-5">
                                    {{ $filtering ? 'No apps match your filter.' : 'No apps yet. Click "Add app" to create the first one.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($applications->hasPages())
                <div class="mt-3">{{ $applications->links('pagination::bootstrap-5') }}</div>
            @endif
        </div>
    </section>
</x-admin-layout>
