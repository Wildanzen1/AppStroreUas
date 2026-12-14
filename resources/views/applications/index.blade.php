<x-store-layout title="Explore Apps">
    @php
        $pill = fn ($on) => 'nav-link' . ($on ? ' active' : '');
        $tone = fn ($name) => match ($name) {
            'Developer' => 'teal',
            'Productivity' => 'violet',
            'Multimedia' => 'rose',
            'Graphics & Design' => 'amber',
            'Security' => 'green',
            default => 'blue',
        };
    @endphp

    <!-- Carousel -->
    <div id="storeCarousel" class="carousel slide os-carousel mt-4" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#storeCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#storeCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#storeCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <a href="{{ route('applications.index') }}"><img src="{{ asset('img/Carousel/photocraft_carousel.png') }}" class="d-block w-100" alt="PixelCraft — vector graphics editor"></a>
            </div>
            <div class="carousel-item">
                <a href="{{ route('applications.index') }}"><img src="{{ asset('img/Carousel/wordcraft_carousel.png') }}" class="d-block w-100" alt="NoteNest — Markdown notes"></a>
            </div>
            <div class="carousel-item">
                <a href="{{ route('applications.index') }}"><img src="{{ asset('img/Carousel/spotube_carousel.png') }}" class="d-block w-100" alt="VeloPlayer — media player"></a>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#storeCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#storeCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <section class="container my-5">
        @if(request('search'))
            <div class="card os-card p-3 mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span class="small fw-semibold text-accent">
                        <i class="bi bi-search me-1"></i>Search results for "{{ request('search') }}"
                    </span>
                    <a href="{{ route('search', ['q' => request('search')]) }}" class="btn btn-sm btn-outline-accent">Open search</a>
                </div>
            </div>
        @endif

        <div class="text-center mb-4">
            <span class="badge rounded-pill bg-accent">{{ $applications->total() }} apps</span>
        </div>

        <ul class="nav os-pills justify-content-center flex-wrap mb-4">
            @foreach(['popular' => 'Popular', 'updated' => 'Updated', 'recent' => 'Recently Added'] as $key => $label)
                <li class="nav-item">
                    <a href="{{ route('applications.index', array_filter(['sort' => $key, 'search' => request('search'), 'category' => request('category')])) }}"
                       class="{{ $pill(request('sort', 'popular') === $key) }}">{{ $label }}</a>
                </li>
            @endforeach
        </ul>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
            @forelse($applications as $app)
                <div class="col">
                    <a href="{{ route('applications.show', $app->slug) }}" class="app-card-link"
                       aria-label="View details for {{ $app->name }}">
                        <div class="card h-100 app-card p-2">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    @if($app->cover_image)
                                        <img src="{{ asset('storage/'.$app->cover_image) }}" alt="{{ $app->name }}"
                                             class="rounded-3 flex-shrink-0 object-fit-cover"
                                             style="width:52px;height:52px;">
                                    @else
                                        <div class="os-icon-box tone-{{ $tone($app->category->name ?? '') }}">
                                            <i class="bi bi-box"></i>
                                        </div>
                                    @endif
                                    <div style="min-width:0;">
                                        <h5 class="card-title mb-0 fw-bold text-truncate">{{ $app->name }}</h5>
                                        <span class="os-tag mt-1 d-inline-block">{{ $app->category->name ?? 'Other' }}</span>
                                    </div>
                                </div>
                                <p class="card-text small flex-grow-1 mb-3">{{ $app->short_description }}</p>
                                <div class="d-flex justify-content-between align-items-center pt-3 card-footer-line mt-auto">
                                    <span class="small text-muted-custom">
                                        <i class="bi bi-download me-1"></i>{{ number_format($app->downloads_count) }}
                                    </span>
                                    <span class="small text-accent fw-semibold">Open <i class="bi bi-arrow-right ms-1"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5 empty-state">
                        <i class="bi bi-search fs-1 d-block mb-3"></i>
                        <p class="mb-0">No apps match your search.</p>
                        <a href="{{ route('applications.index') }}" class="btn btn-outline-accent btn-sm mt-3">View all apps</a>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $applications->links('pagination::bootstrap-5') }}
        </div>
    </section>
</x-store-layout>
