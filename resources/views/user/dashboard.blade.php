<x-store-layout title="My Dashboard">
    <div class="container my-5">
        @if(session('success'))
            <div class="alert alert-success border-0">{{ session('success') }}</div>
        @endif

        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <h1 class="section-title fs-2 mb-1">My dashboard</h1>
                <p class="text-muted-custom small mb-0">Apps you downloaded and requests you sent.</p>
            </div>
            <span class="badge rounded-pill bg-accent">{{ $downloads->count() }} {{ $downloads->count() === 1 ? 'app' : 'apps' }}</span>
        </div>

        <section>
            <h2 class="section-title fs-4 mb-3">Downloaded apps</h2>
            <div class="row g-3">
            @forelse($downloads as $download)
                @php($app = $download->application)
                    <div class="col-md-6 col-lg-4">
                        <a href="{{ route('applications.show', $app->slug) }}" class="app-card-link">
                            <div class="card h-100 app-card p-3">
                                <div class="d-flex align-items-center gap-3">
                                    @if($app->cover_image)
                                        <img src="{{ asset('storage/'.$app->cover_image) }}" alt="" class="rounded-3 flex-shrink-0 object-fit-cover" style="width:44px;height:44px;">
                                    @else
                                        <div class="os-icon-box tone-teal" style="width:44px;height:44px;font-size:1.2rem"><i class="bi bi-box"></i></div>
                                    @endif
                                    <div>
                                        <h6 class="card-title mb-0 fw-bold">{{ $app->name }}</h6>
                                        <span class="text-muted-custom" style="font-size:.78rem">{{ $app->category->name ?? 'Other' }}</span>
                                    </div>
                                </div>
                                <p class="card-text small text-muted-custom mt-3 mb-0">{{ $app->short_description }}</p>
                            </div>
                        </a>
                    </div>
            @empty
                <div class="col-12"><p class="text-muted-custom small mb-0">No downloads yet. <a href="{{ route('applications.index') }}" class="text-accent">Browse apps</a> to get started.</p></div>
            @endforelse
            </div>
        </section>

        <section class="mt-5">
            <h2 class="section-title fs-4 mb-3">Request an app</h2>
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="card os-card p-4">
                        <form method="POST" action="{{ route('user.requests.store') }}" class="os-form">
                            @csrf
                            <label for="name" class="form-label">App name</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}"
                                   class="form-control mb-3 @error('name') is-invalid @enderror"
                                   placeholder="e.g. TermiFlow" required minlength="2">
                            @error('name') <div class="invalid-feedback d-block mb-2">{{ $message }}</div> @enderror

                            <label for="details" class="form-label">Details (optional)</label>
                            <textarea id="details" name="details" rows="3"
                                      class="form-control @error('details') is-invalid @enderror"
                                      placeholder="What should this app do?">{{ old('details') }}</textarea>
                            @error('details') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror

                            <button type="submit" class="btn btn-accent w-100 rounded-pill mt-3">Send request</button>
                        </form>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="card os-card p-4 h-100">
                        <h5 class="fw-bold mb-3">My requests</h5>
                        <div class="scroll-box">
                        @forelse($appRequests as $requestItem)
                            <div class="review-item d-flex justify-content-between align-items-center gap-3 py-3">
                                <div>
                                    <strong class="small">{{ $requestItem->name }}</strong>
                                    <p class="small text-muted-custom mb-0">{{ $requestItem->details }}</p>
                                </div>
                                <span class="badge text-bg-secondary">{{ ucfirst($requestItem->status) }}</span>
                            </div>
                        @empty
                            <p class="text-muted-custom small mb-0">No requests yet.</p>
                        @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="mt-5">
            <h2 class="section-title fs-4 mb-3">Download history</h2>
            <div class="card os-card p-4">
                <div class="table-responsive scroll-box">
                    <table class="table table-dark table-borderless align-middle mb-0">
                        <thead><tr class="text-muted-custom small text-uppercase"><th>App</th><th>Date</th></tr></thead>
                        <tbody>
                            @forelse($downloads as $download)
                                <tr>
                                    <td class="py-3"><strong class="small">{{ $download->application->name ?? 'App' }}</strong></td>
                                    <td class="py-3 text-muted-custom small">{{ $download->created_at->format('d F Y') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="py-4 text-center text-muted-custom small">No downloads yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</x-store-layout>
