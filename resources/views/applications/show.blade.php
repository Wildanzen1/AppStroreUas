<x-store-layout :title="$application->name">
    @php
        $avg = $application->reviews->avg('rating') ?? 0;
        $count = $application->reviews->count();
        $toneFor = fn ($name) => match ($name) {
            'Developer' => 'teal',
            'Productivity' => 'violet',
            'Multimedia' => 'rose',
            'Graphics & Design' => 'amber',
            'Security' => 'green',
            default => 'blue',
        };
        $tone = match ($application->category->name ?? '') {
            'Developer' => 'teal',
            'Productivity' => 'violet',
            'Multimedia' => 'rose',
            'Graphics & Design' => 'amber',
            'Security' => 'green',
            default => 'blue',
        };
        $starClass = fn ($i) => $avg >= $i ? 'bi-star-fill' : ($avg > $i - 1 ? 'bi-star-half' : 'bi-star');
    @endphp

    <div class="container py-4">
        @if(session('success'))
            <div class="alert alert-success border-0">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger border-0">{{ session('error') }}</div>
        @endif

        <nav aria-label="breadcrumb" class="os-breadcrumb mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('applications.index') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('search') }}">Apps</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $application->name }}</li>
            </ol>
        </nav>

        <!-- App hero -->
        <section class="py-4">
            <div class="row align-items-center g-4">
                <div class="col-auto">
                    @if($application->cover_image)
                        <img src="{{ asset('storage/'.$application->cover_image) }}" alt="{{ $application->name }}"
                             class="rounded-4 object-fit-cover" style="width:84px;height:84px;">
                    @else
                        <div class="os-icon-box tone-{{ $tone }}" style="width:84px;height:84px;font-size:2.6rem;">
                            <i class="bi bi-box"></i>
                        </div>
                    @endif
                </div>
                <div class="col">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <h1 class="section-title fs-1 mb-0">{{ $application->name }}</h1>
                        <a href="{{ route('search', ['category' => $application->category->name ?? '']) }}"
                           class="os-tag">{{ $application->category->name ?? 'Other' }}</a>
                    </div>
                    <p class="text-muted-custom mb-2">{{ $application->short_description }}</p>
                    @if($application->developer)
                        <span class="text-muted-custom small"><i class="bi bi-person-badge me-1"></i>{{ $application->developer }}</span>
                    @endif
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="small text-muted-custom mb-2">Download for</div>
                    <div class="d-flex flex-wrap gap-2 justify-content-md-end">
                        @php
                            $downloads = is_array($application->downloads) && count($application->downloads)
                                ? $application->downloads
                                : [['platform' => $application->platform, 'url' => null]];
                        @endphp
                        @foreach($downloads as $item)
                            @php
                                $downloadRoute = route('applications.download', [
                                    'application' => $application->slug,
                                    'platform' => $item['platform'],
                                ]);
                            @endphp
                            <a href="{{ auth()->check() ? $downloadRoute : route('login', ['redirect' => url()->full()]) }}"
                               class="btn btn-sm btn-accent rounded-pill px-3">
                                <i class="bi bi-download me-1"></i>{{ $item['platform'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="row g-3">
                <div class="col-4"><div class="os-meta-label">Version</div><div class="os-meta-value">v{{ $application->version }}</div></div>
                <div class="col-4"><div class="os-meta-label">Updated</div><div class="os-meta-value">{{ $application->updated_at->translatedFormat('d F Y') }}</div></div>
                <div class="col-4">
                    <div class="os-meta-label">GitHub stars</div>
                    <div class="os-meta-value">
                        @if($stars !== null)
                            <i class="bi bi-star-fill text-warning me-1"></i>{{ number_format($stars) }}
                        @else
                            <a href="{{ $application->source }}" target="_blank" rel="noopener noreferrer" class="text-accent text-decoration-none">
                                <i class="bi bi-star me-1"></i>View on GitHub
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <!-- Screenshots -->
        <section class="mt-5">
            <h2 class="section-title fs-4 mb-3">Screenshots</h2>
            @php($shots = is_array($application->screenshots) ? $application->screenshots : [])
            @if(count($shots))
                <div id="screenshotCarousel" class="carousel slide os-carousel" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        @foreach($shots as $i => $src)
                            <button type="button" data-bs-target="#screenshotCarousel" data-bs-slide-to="{{ $i }}"
                                    class="{{ $i === 0 ? 'active' : '' }}" aria-label="Slide {{ $i + 1 }}"></button>
                        @endforeach
                    </div>
                    <div class="carousel-inner">
                        @foreach($shots as $i => $src)
                            <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                                <img src="{{ asset('storage/'.$src) }}" class="d-block w-100 rounded-3" alt="Screenshot {{ $i + 1 }}">
                            </div>
                        @endforeach
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#screenshotCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#screenshotCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            @else
                <p class="text-muted-custom small mb-0">No screenshots yet.</p>
            @endif
        </section>

        <!-- Description & features -->
        <section class="row g-4 mt-4">
            <div class="col-lg-7">
                <h2 class="section-title fs-4 mb-3">About this app</h2>
                <p class="text-muted-custom mb-0" style="white-space:pre-line;">{{ $application->description ?: $application->short_description }}</p>
            </div>
            <div class="col-lg-5">
                <h2 class="section-title fs-4 mb-3">Key features</h2>
                <ul class="list-unstyled text-muted-custom mb-0">
                    @forelse(($application->features ?? []) as $feature)
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-accent me-2"></i>{{ $feature }}</li>
                    @empty
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-accent me-2"></i>Available for {{ $application->platform }}</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-accent me-2"></i>Latest version {{ $application->version }}</li>
                        <li class="mb-0"><i class="bi bi-check-circle-fill text-accent me-2"></i>Ad-free experience</li>
                    @endforelse
                </ul>
            </div>
        </section>

        @if($application->whats_new)
            <section class="mt-4">
                <div class="os-highlight-box p-4">
                    <h2 class="section-title fs-5 mb-2"><i class="bi bi-stars me-2"></i>What's new</h2>
                    <p class="text-muted-custom small mb-0" style="white-space:pre-line">{{ $application->whats_new }}</p>
                </div>
            </section>
        @endif

        <!-- Project links -->
        <section class="mt-4">
            <h2 class="section-title fs-5 mb-3">Project Home</h2>
            <div class="d-flex flex-wrap gap-2">
                @if($application->homepage)
                    <a href="{{ $application->homepage }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-accent rounded-pill px-3">
                        <i class="bi bi-globe me-1"></i>Website
                    </a>
                @endif
                @if($application->source)
                    <a href="{{ $application->source }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-accent rounded-pill px-3">
                        <i class="bi bi-github me-1"></i>Source code
                    </a>
                @endif
                @if(!$application->homepage && !$application->source)
                    <span class="text-muted-custom small">Project links are not available yet.</span>
                @endif
            </div>
        </section>

        <!-- Ratings & reviews -->
        <section class="mt-5" id="reviews">
            <div class="mb-4"><h2 class="section-title fs-4 mb-0">Ratings and reviews</h2></div>

            @auth
                <div class="rating-hero d-flex align-items-center gap-4 mb-4">
                    <div class="text-center">
                        <div class="rating-number">{{ number_format($avg, 1) }}</div>
                        <div class="review-stars fs-5">
                            @for($i = 1; $i <= 5; $i++)<i class="bi {{ $starClass($i) }}"></i>@endfor
                        </div>
                        <div class="text-muted-custom small mt-1">{{ $count }} {{ $count === 1 ? 'review' : 'reviews' }}</div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-lg-4">
                        <form method="POST" action="{{ route('applications.review', $application->slug) }}" class="os-form">
                            @csrf
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="small text-muted-custom">Signed in as {{ auth()->user()->name }}</span>
                            </div>

                            @php($selectedRating = (int) old('rating', $myReview->rating ?? 5))
                            <label class="form-label d-block">Your rating</label>
                            <input type="hidden" id="rating-input" name="rating" value="{{ $selectedRating }}">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <div class="rating-picker" id="rating-picker" role="radiogroup" aria-label="Choose star rating">
                                    @for($i = 1; $i <= 5; $i++)
                                        <button type="button"
                                                class="{{ $i <= $selectedRating ? 'active' : '' }}"
                                                data-value="{{ $i }}"
                                                aria-label="{{ $i }} {{ $i === 1 ? 'star' : 'stars' }}"
                                                aria-checked="{{ $i === $selectedRating ? 'true' : 'false' }}"
                                                role="radio">
                                            <i class="bi {{ $i <= $selectedRating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                        </button>
                                    @endfor
                                </div>
                                <span class="small text-muted-custom fw-semibold" id="rating-label">{{ $selectedRating }}/5</span>
                            </div>
                            @error('rating') <div class="invalid-feedback d-block mb-2">{{ $message }}</div> @enderror

                            <label for="comment" class="form-label">Comment</label>
                            <textarea id="comment" name="comment" rows="4" maxlength="1000" minlength="3"
                                      class="form-control @error('comment') is-invalid @enderror"
                                      placeholder="Share your experience..." required>{{ old('comment', $myReview->comment ?? '') }}</textarea>
                            @error('comment') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror

                            <button type="submit" class="btn btn-accent w-100 rounded-pill mt-3">
                                <i class="bi bi-send me-2"></i>Post review
                            </button>
                        </form>
                    </div>

                    <div class="col-lg-8 scroll-box">
                        @forelse($application->reviews->sortByDesc('created_at') as $review)
                            <div class="review-item d-flex gap-3 py-3">
                                <div class="review-avatar">{{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}</div>
                                <div class="flex-grow-1">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                        <strong class="small">{{ $review->user->name ?? 'User' }}</strong>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="review-stars">
                                                @for($i = 1; $i <= 5; $i++)<i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>@endfor
                                                <span class="ms-1 small fw-semibold text-accent">{{ number_format($review->rating, 1) }}/5</span>
                                            </span>
                                            @if(auth()->id() === $review->user_id || auth()->user()->isAdmin())
                                                <form method="POST"
                                                      action="{{ route('applications.review.destroy', [$application->slug, $review->id]) }}"
                                                      onsubmit="return confirm('Delete this review?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-link text-danger p-0" title="Delete review" aria-label="Delete review">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="review-date mb-2">{{ $review->created_at->translatedFormat('d F Y') }}</div>
                                    <p class="small text-muted-custom mb-0">{{ $review->comment }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted-custom small mb-0">No reviews yet. Be the first to write one!</p>
                        @endforelse
                    </div>
                </div>
            @else
                <div id="review-view-gate" class="text-center py-5">
                    <i class="bi bi-lock-fill text-accent fs-2 d-block mb-3"></i>
                    <h5 class="fw-bold mb-2">Login to see reviews</h5>
                    <p class="text-muted-custom small mb-3">Sign in to view ratings and reviews from other users.</p>
                    <a href="{{ route('login', ['redirect' => url()->full()]) }}" class="btn btn-accent btn-sm rounded-pill px-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Sign in
                    </a>
                </div>
            @endauth
        </section>

        <!-- Related apps -->
        <section class="mt-5">
            <h2 class="section-title fs-4 mb-3">Related apps</h2>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                @foreach($related as $item)
                    <div class="col">
                        <a href="{{ route('applications.show', $item->slug) }}" class="app-card-link"
                           aria-label="View details for {{ $item->name }}">
                            <div class="card h-100 app-card p-2">
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        @if($item->cover_image)
                                            <img src="{{ asset('storage/'.$item->cover_image) }}" alt="" class="rounded-3 flex-shrink-0 object-fit-cover" style="width:52px;height:52px;">
                                        @else
                                            <div class="os-icon-box tone-{{ $toneFor($item->category->name ?? '') }}">
                                                <i class="bi bi-box"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <h6 class="card-title mb-0 fw-bold">{{ $item->name }}</h6>
                                            <span class="text-muted-custom" style="font-size:.78rem">{{ $item->category->name ?? 'Other' }}</span>
                                        </div>
                                    </div>
                                    <p class="card-text small flex-grow-1 mb-0">{{ $item->short_description }}</p>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <script>
        (function () {
            const picker = document.getElementById('rating-picker');
            const input = document.getElementById('rating-input');
            const label = document.getElementById('rating-label');
            if (!picker || !input) return;

            const buttons = [...picker.querySelectorAll('button[data-value]')];
            let current = Number(input.value) || 5;

            function paint(val) {
                buttons.forEach((btn) => {
                    const n = Number(btn.dataset.value);
                    const on = n <= val;
                    btn.classList.toggle('active', on);
                    btn.setAttribute('aria-checked', n === current ? 'true' : 'false');
                    const icon = btn.querySelector('i');
                    if (icon) icon.className = 'bi ' + (on ? 'bi-star-fill' : 'bi-star');
                });
                if (label) label.textContent = val + '/5';
            }

            buttons.forEach((btn) => {
                const val = Number(btn.dataset.value);
                btn.addEventListener('mouseenter', () => paint(val));
                btn.addEventListener('click', () => {
                    current = val;
                    input.value = String(val);
                    paint(current);
                });
            });

            picker.addEventListener('mouseleave', () => paint(current));
            paint(current);
        })();
    </script>
</x-store-layout>
