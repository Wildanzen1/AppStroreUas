<x-store-layout title="My Dashboard">
    <div class="container my-5">
        @if(session('success'))
            <div class="alert alert-success border-0">{{ session('success') }}</div>
        @endif

        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <h1 class="section-title fs-2 mb-1">My dashboard</h1>
                <p class="text-muted-custom small mb-0">Manage your profile, rating history, and app requests.</p>
            </div>
            <a href="{{ route('applications.index') }}" class="btn btn-sm btn-outline-accent rounded-pill px-3">
                <i class="bi bi-grid me-1"></i>Explore apps
            </a>
        </div>

        <section>
            <h2 class="section-title fs-4 mb-3">Profile</h2>
            <div class="card os-card p-4">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="os-icon-box tone-teal" style="width:56px;height:56px;font-size:1.6rem">
                        <i class="bi bi-person-circle"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0">{{ auth()->user()->name }}</h5>
                        <span class="text-muted-custom small">{{ auth()->user()->email }}</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('user.profile.update') }}" class="os-form row g-3 align-items-end">
                    @csrf
                    @method('PATCH')
                    <div class="col-md-6">
                        <label for="username" class="form-label">Username</label>
                        <input id="username" name="username" type="text" value="{{ old('username', auth()->user()->name) }}"
                               class="form-control @error('username') is-invalid @enderror" required minlength="2" maxlength="40">
                        @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email address</label>
                        <div class="form-control-plaintext border rounded px-3 py-2 text-muted-custom">
                            {{ auth()->user()->email }}
                        </div>
                    </div>
                    <div class="col-12"><button type="submit" class="btn btn-accent rounded-pill px-4">Save profile</button></div>
                </form>
            </div>
        </section>

        <section class="mt-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="section-title fs-4 mb-0">My rating history</h2>
                <span class="badge rounded-pill bg-accent">{{ $reviews->count() }} {{ $reviews->count() === 1 ? 'review' : 'reviews' }}</span>
            </div>
            <div class="card os-card p-4">
                <div class="scroll-box">
                    @forelse($reviews as $review)
                        @php($app = $review->application)
                        @if($app)
                            <div class="review-item d-flex flex-wrap justify-content-between align-items-start gap-3 py-3">
                                <div class="d-flex align-items-start gap-3 flex-grow-1" style="min-width:220px;">
                                    <a href="{{ route('applications.show', $app->slug) }}#reviews" class="flex-shrink-0 text-decoration-none">
                                        @if($app->cover_image)
                                            <img src="{{ asset('storage/'.$app->cover_image) }}" alt="{{ $app->name }}"
                                                 class="rounded-3 object-fit-cover" style="width:44px;height:44px;">
                                        @else
                                            <div class="os-icon-box tone-teal" style="width:44px;height:44px;font-size:1.15rem;">
                                                <i class="bi bi-box"></i>
                                            </div>
                                        @endif
                                    </a>
                                    <div class="flex-grow-1" style="min-width:0;">
                                        <div class="d-flex flex-wrap align-items-center gap-2">
                                            <a href="{{ route('applications.show', $app->slug) }}#reviews"
                                               class="fw-bold small text-white text-decoration-none">{{ $app->name }}</a>
                                            <span class="os-tag">{{ $app->category->name ?? 'Other' }}</span>
                                        </div>
                                        <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                                            <span class="review-stars">
                                                @for($i = 1; $i <= 5; $i++)<i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>@endfor
                                                <span class="ms-1 small fw-semibold text-accent">{{ number_format($review->rating, 1) }}/5</span>
                                            </span>
                                            <span class="review-date">&middot; {{ $review->updated_at->translatedFormat('d F Y') }}</span>
                                        </div>
                                        <p class="small text-muted-custom mt-2 mb-0">{{ $review->comment }}</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                    <a href="{{ route('applications.show', $app->slug) }}#reviews"
                                       class="btn btn-sm btn-outline-accent rounded-pill px-3">Edit</a>
                                    <form method="POST"
                                          action="{{ route('applications.review.destroy', [$app->slug, $review->id]) }}"
                                          onsubmit="return confirm('Delete this review?');">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="from" value="dashboard">
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Delete</button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    @empty
                        <p class="text-muted-custom small mb-0">
                            No ratings yet. <a href="{{ route('applications.index') }}" class="text-accent">Explore apps</a> to leave your first review!
                        </p>
                    @endforelse
                </div>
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
    </div>
</x-store-layout>
