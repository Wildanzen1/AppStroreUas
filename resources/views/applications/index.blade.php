<x-store-layout title="Marketplace Aplikasi">

    {{-- CAROUSEL --}}
    <div id="storeCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner mt-3 rounded-4" style="max-width: 1000px; margin: 0 auto;">
            <div class="carousel-item active">
                <img src="{{ asset('img/Carousel/photocraft_carousel.png') }}" class="d-block w-100" alt="photocraft">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('img/Carousel/wordcraft_carousel.png') }}" class="d-block w-100" alt="wordcraft">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('img/Carousel/spotube_carousel.png') }}" class="d-block w-100" alt="spotube">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#storeCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Sebelumnya</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#storeCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Berikutnya</span>
        </button>
    </div>

    <div class="container my-4">

        {{-- Area yang di-update tanpa reload oleh public/js/market.js --}}
        <div id="market-results">

            {{-- FILTER --}}
            @php
                $pill = fn ($on) => 'nav-link' . ($on ? ' active' : '');
            @endphp

            <ul class="nav nav-pills justify-content-center flex-wrap gap-1 mt-3">
                <li class="nav-item">
                    <a href="{{ route('applications.index', array_filter(['search' => request('search')])) }}"
                       class="{{ $pill(!request('filter') && !request('category')) }}">Semua</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('applications.index', array_filter(['filter' => 'free', 'search' => request('search')])) }}"
                       class="{{ $pill(request('filter') === 'free') }}">Gratis</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('applications.index', array_filter(['filter' => 'premium', 'search' => request('search')])) }}"
                       class="{{ $pill(request('filter') === 'premium') }}">Premium</a>
                </li>
                @foreach($categories as $category)
                    <li class="nav-item">
                        <a href="{{ route('applications.index', array_filter(['category' => $category->slug, 'search' => request('search')])) }}"
                           class="{{ $pill(request('category') === $category->slug) }}">{{ $category->name }}</a>
                    </li>
                @endforeach
            </ul>

            <p class="text-center text-secondary small mt-3 mb-0">
                Menampilkan <span class="fw-bold text-light">{{ $applications->total() }}</span> aplikasi
                @if(request('search'))
                    untuk "<span class="text-light">{{ request('search') }}</span>"
                @endif
            </p>

            {{-- GRID APLIKASI --}}
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mt-1">

                @forelse($applications as $app)
                    <div class="col">
                        <div class="card card-app h-100 bg-dark-subtle border-secondary rounded-4 p-2">
                            <div class="card-body d-flex flex-column">

                                {{-- Header: ikon + judul + kategori --}}
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    @if($app->cover_image)
                                        <img src="{{ asset('storage/'.$app->cover_image) }}" alt="{{ $app->name }}"
                                             class="rounded-3 flex-shrink-0 object-fit-cover" style="width:52px;height:52px;">
                                    @else
                                        <div class="d-flex align-items-center justify-content-center rounded-3 bg-info-subtle text-info-emphasis fw-bold fs-4 flex-shrink-0"
                                             style="width:52px;height:52px;">
                                            {{ strtoupper(substr($app->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div style="min-width:0;">
                                        <h5 class="card-title mb-0 fw-bold text-truncate">{{ $app->name }}</h5>
                                        <small class="text-secondary d-block text-truncate">{{ $app->category->name ?? 'Lainnya' }}</small>
                                    </div>
                                </div>

                                {{-- Deskripsi singkat --}}
                                <p class="card-text text-secondary small flex-grow-1 clamp-2">
                                    {{ $app->short_description }}
                                </p>

                                <div class="mb-3">
                                    <span class="badge {{ $app->is_free ? 'text-bg-success' : 'text-bg-warning' }}">
                                        {{ $app->is_free ? 'FREE' : 'PREMIUM' }}
                                    </span>
                                    <span class="badge text-bg-secondary">{{ $app->platform }}</span>
                                </div>

                                {{-- Footer: harga/unduhan + tombol --}}
                                <div class="d-flex justify-content-between align-items-center pt-3 border-top border-secondary">
                                    <div>
                                        <span class="d-block small fw-semibold">
                                            {{ $app->is_free ? 'Gratis' : 'Rp '.number_format($app->price, 0, ',', '.') }}
                                        </span>
                                        <span class="small text-secondary">
                                            <i class="bi bi-download me-1"></i>{{ number_format($app->downloads_count) }}
                                        </span>
                                    </div>
                                    <a href="{{ route('applications.show', $app->slug) }}"
                                       class="btn btn-sm btn-get fw-semibold px-3 rounded-pill stretched-link">
                                        {{ $app->is_free ? 'Get' : 'Beli' }}
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="card bg-dark-subtle border-secondary rounded-4 text-center p-5">
                            <i class="bi bi-search fs-1 text-secondary"></i>
                            <h5 class="fw-bold mt-3">Aplikasi Tidak Ditemukan</h5>
                            <p class="text-secondary small">Coba gunakan kata kunci atau kategori lainnya.</p>
                            <div>
                                <a href="{{ route('applications.index') }}" class="btn btn-get fw-semibold rounded-pill px-4">
                                    Lihat Semua Aplikasi
                                </a>
                            </div>
                        </div>
                    </div>
                @endforelse

            </div>

            {{-- PAGINATION --}}
            <div class="d-flex justify-content-center mt-5">
                {{ $applications->withQueryString()->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

</x-store-layout>
