<x-admin-layout title="Admin Dashboard">
    @if(session('success'))
        <div class="alert alert-success border-0">{{ session('success') }}</div>
    @endif

    <div class="mb-4">
        <h1 class="section-title fs-2 mb-1">Admin dashboard</h1>
        <p class="text-muted-custom small mb-0">Manage apps and review requests.</p>
    </div>

    <div class="row g-3 mb-5">
        @foreach([
            ['Users', $totalUsers],
            ['Applications', $totalApplications],
            ['Published', $publishedApplications],
            ['Categories', $totalCategories],
            ['Downloads', $totalDownloads],
            ['Requests', $appRequests->count()],
        ] as $stat)
            <div class="col-6 col-md-4 col-lg-2">
                <div class="card os-card p-3">
                    <div class="os-meta-label">{{ $stat[0] }}</div>
                    <div class="fs-3 fw-bold text-accent">{{ $stat[1] }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <section>
        <h2 class="section-title fs-4 mb-3">App requests</h2>
        <div class="card os-card p-4">
            @forelse($appRequests as $requestItem)
                <div class="review-item d-flex flex-wrap justify-content-between align-items-center gap-3 py-3">
                    <div>
                        <strong class="small">{{ $requestItem->name }}</strong>
                        <p class="small text-muted-custom mb-0">{{ $requestItem->details }} · {{ $requestItem->user->name ?? 'User' }}</p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge {{ $requestItem->status === 'approved' ? 'text-bg-success' : ($requestItem->status === 'rejected' ? 'text-bg-danger' : 'text-bg-secondary') }}">
                            {{ ucfirst($requestItem->status) }}
                        </span>
                        @foreach(['approved' => 'Approve', 'rejected' => 'Reject', 'pending' => 'Pending'] as $status => $label)
                            <form method="POST" action="{{ route('admin.requests.update', $requestItem) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="{{ $status }}">
                                <button type="submit" class="btn btn-sm btn-outline-accent">{{ $label }}</button>
                            </form>
                        @endforeach
                    </div>
                </div>
            @empty
                <p class="text-muted-custom small mb-0">No app requests yet.</p>
            @endforelse
        </div>
    </section>

    <section class="mt-5">
        <h2 class="section-title fs-4 mb-3">Applications</h2>
        <div class="card os-card p-4">
            <div class="table-responsive">
                <table class="table table-dark table-borderless align-middle mb-0">
                    <thead>
                        <tr class="text-muted-custom small text-uppercase">
                            <th>App</th><th>Category</th><th>Version</th><th>Downloads</th><th>Status</th><th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(\App\Models\Application::with('category')->latest()->get() as $app)
                            <tr>
                                <td class="py-3"><strong class="small">{{ $app->name }}</strong></td>
                                <td class="py-3 text-muted-custom small">{{ $app->category->name ?? '-' }}</td>
                                <td class="py-3 text-muted-custom small">v{{ $app->version }}</td>
                                <td class="py-3 text-muted-custom small">{{ number_format($app->downloads_count) }}</td>
                                <td class="py-3"><span class="badge {{ $app->status === 'published' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($app->status) }}</span></td>
                                <td class="py-3"><a href="{{ route('admin.applications.edit', $app) }}" class="btn btn-sm btn-outline-accent">Edit</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</x-admin-layout>
