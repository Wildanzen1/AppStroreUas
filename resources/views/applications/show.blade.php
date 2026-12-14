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
                    <span class="text-muted-custom small"><i class="bi bi-people me-1"></i>Open source</span>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="small text-muted-custom mb-2">Download for</div>
                    <div class="d-flex flex-wrap gap-2 justify-content-md-end">
                        @auth
                            <a href="{{ route('applications.download', $application->slug) }}" class="btn btn-sm btn-accent rounded-pill px-3">
                                <i class="bi bi-download me-1"></i>{{ $application->platform }}
                            </a>
                        @else
                            <a href="{{ route('login', ['redirect' => url()->full()]) }}" class="btn btn-sm btn-accent rounded-pill px-3">
                                <i class="bi bi-download me-1"></i>{{ $application->platform }}
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="row g-3">
                <div class="col-4"><div class="os-meta-label">Version</div><div class="os-meta-value">v{{ $application->version }}</div></div>
                <div class="col-4"><div class="os-meta-label">Updated</div><div class="os-meta-value">{{ $application->updated_at->translatedFormat('d F Y') }}</div></div>
                <div class="col-4"><div class="os-meta-label">Downloads</div><div class="os-meta-value">{{ number_format($application->downloads_count) }}</div></div>
            </div>
        </section>

        <!-- Screenshots -->
        <section class="mt-5">
            <h2 class="section-title fs-4 mb-3">Screenshots</h2>
            <div id="screenshotCarousel" class="carousel slide os-carousel" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#screenshotCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#screenshotCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#screenshotCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active"><img src="{{ asset('img/Carousel/photocraft_carousel.png') }}" class="d-block w-100 rounded-3" alt="Screenshot 1"></div>
                    <div class="carousel-item"><img src="{{ asset('img/Carousel/wordcraft_carousel.png') }}" class="d-block w-100 rounded-3" alt="Screenshot 2"></div>
                    <div class="carousel-item"><img src="{{ asset('img/Carousel/spotube_carousel.png') }}" class="d-block w-100 rounded-3" alt="Screenshot 3"></div>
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
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-accent me-2"></i>Available for {{ $application->platform }}</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-accent me-2"></i>Latest version {{ $application->version }}</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-accent me-2"></i>Open source and ad-free</li>
                        <li class="mb-0"><i class="bi bi-check-circle-fill text-accent me-2"></i>{{ number_format($application->downloads_count) }} downloads</li>
                    </ul>
            </div>
        </section>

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

                            <label for="rating" class="form-label">Your rating</label>
                            <select id="rating" name="rating" class="form-control mb-3 @error('rating') is-invalid @enderror" required>
                                @for($i = 5; $i >= 1; $i--)
                                    <option value="{{ $i }}" @selected(old('rating', $myReview->rating ?? 5) == $i)>{{ $i }} stars</option>
                                @endfor
                            </select>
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
                                    <div class="d-flex flex-wrap justify-content-between gap-2">
                                        <strong class="small">{{ $review->user->name ?? 'User' }}</strong>
                                        <span class="review-stars">
                                            @for($i = 1; $i <= 5; $i++)<i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>@endfor
                                            <span class="ms-1 small fw-semibold text-accent">{{ number_format($review->rating, 1) }}/5</span>
                                        </span>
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
</x-store-layout>
