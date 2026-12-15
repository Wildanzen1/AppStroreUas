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
            <span class="badge rounded-pill bg-accent">{{ $all->count() }} apps</span>
        </div>

        <ul class="nav os-pills justify-content-center flex-wrap mb-4" role="tablist">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-popular" type="button">Popular</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-updated" type="button">Updated</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-recent" type="button">Recently Added</button></li>
        </ul>

        <div class="tab-content">
            @foreach(['popular' => $popular, 'updated' => $updated, 'recent' => $recent] as $key => $list)
                <div class="tab-pane fade {{ $key === 'popular' ? 'show active' : '' }}" id="tab-{{ $key }}">
                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                        @forelse($list as $app)
                            @include('applications._card', ['app' => $app, 'tone' => $tone])
                        @empty
                            <div class="col-12">
                                <div class="text-center py-5 empty-state">
                                    <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                    <p class="mb-0">No apps in this list yet.</p>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</x-store-layout>
