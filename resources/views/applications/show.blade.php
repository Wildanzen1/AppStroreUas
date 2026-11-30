<x-store-layout :title="$application->name">
    @php
        $avg = $application->reviews->avg('rating');
        $count = $application->reviews->count();
    @endphp

    <div class="container py-4">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('applications.index') }}" class="link-info text-decoration-none">Marketplace</a></li>
                <li class="breadcrumb-item">{{ $application->category->name ?? 'Lainnya' }}</li>
                <li class="breadcrumb-item active" aria-current="page">{{ $application->name }}</li>
            </ol>
        </nav>

        <div class="row g-4">

            {{-- KONTEN --}}
            <div class="col-lg-8">

                {{-- Header aplikasi --}}
                <div class="d-flex flex-column flex-sm-row gap-4 align-items-start mb-4">
                    @if($application->cover_image)
                        <img src="{{ asset('storage/'.$application->cover_image) }}" alt="{{ $application->name }}"
                             class="rounded-4 object-fit-cover flex-shrink-0" style="width:112px;height:112px;">
                    @else
                        <div class="d-flex align-items-center justify-content-center rounded-4 bg-info-subtle text-info-emphasis fw-bold flex-shrink-0"
                             style="width:112px;height:112px;font-size:3rem;">
                            {{ strtoupper(substr($application->name, 0, 1)) }}
                        </div>
                    @endif

                    <div>
                        <span class="badge rounded-pill text-bg-info">{{ $application->category->name ?? 'Lainnya' }}</span>
                        <h1 class="fw-bold mt-2 mb-1">{{ $application->name }}</h1>
                        <p class="text-secondary mb-2">{{ $application->developer ?? 'Unknown developer' }}</p>
                        @if($application->short_description)
                            <p class="mb-0">{{ $application->short_description }}</p>
                        @endif
                    </div>
                </div>

                {{-- Statistik --}}
                <div class="card bg-dark-subtle border-secondary rounded-4 mb-4">
                    <div class="row row-cols-2 row-cols-sm-4 g-0 text-center">
                        <div class="col p-3 border-end border-secondary">
                            <div class="fs-5 fw-bold">{{ $avg ? number_format($avg, 1) : '–' }} <i class="bi bi-star-fill text-warning"></i></div>
                            <div class="small text-secondary">{{ $count }} ulasan</div>
                        </div>
                        <div class="col p-3 border-end border-secondary">
                            <div class="fs-5 fw-bold">{{ number_format($application->downloads_count) }}</div>
                            <div class="small text-secondary">Unduhan</div>
                        </div>
                        <div class="col p-3 border-end border-secondary">
                            <div class="fs-5 fw-bold">v{{ $application->version }}</div>
                            <div class="small text-secondary">Versi</div>
                        </div>
                        <div class="col p-3">
                            <div class="fs-5 fw-bold">{{ $application->platform }}</div>
                            <div class="small text-secondary">Platform</div>
                        </div>
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div class="card bg-dark-subtle border-secondary rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold">Tentang aplikasi ini</h2>
                        <div class="text-secondary mt-3" style="white-space: pre-line;">{{ $application->description ?? $application->short_description }}</div>
                    </div>
                </div>

                {{-- Ulasan --}}
                <div class="card bg-dark-subtle border-secondary rounded-4">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold">Ulasan pengguna</h2>

                        @auth
                            @if(auth()->user()->role === 'user' && $owned)
                                <form method="POST" action="{{ route('applications.review', $application->slug) }}"
                                      class="border border-secondary rounded-3 p-3 my-3">
                                    @csrf
                                    <p class="fw-semibold small mb-2">{{ $myReview ? 'Ubah ulasanmu' : 'Tulis ulasan' }}</p>

                                    <select name="rating" required class="form-select mb-2 @error('rating') is-invalid @enderror" style="max-width:200px;">
                                        @for($i = 5; $i >= 1; $i--)
                                            <option value="{{ $i }}" @selected(old('rating', $myReview->rating ?? 5) == $i)>{{ str_repeat('★', $i) }} ({{ $i }})</option>
                                        @endfor
                                    </select>
                                    @error('rating') <div class="text-danger small mb-2">{{ $message }}</div> @enderror

                                    <textarea name="comment" rows="3" placeholder="Ceritakan pengalamanmu..."
                                              class="form-control mb-2 @error('comment') is-invalid @enderror">{{ old('comment', $myReview->comment ?? '') }}</textarea>
                                    @error('comment') <div class="text-danger small mb-2">{{ $message }}</div> @enderror

                                    <button class="btn btn-get fw-semibold px-4">Kirim</button>
                                </form>
                            @endif
                        @endauth

                        <div class="mt-3 d-flex flex-column gap-4">
                            @forelse($application->reviews->sortByDesc('created_at') as $review)
                                <div class="d-flex gap-3">
                                    <div class="rounded-circle bg-info-subtle text-info-emphasis fw-bold d-flex align-items-center justify-content-center flex-shrink-0"
                                         style="width:40px;height:40px;">
                                        {{ strtoupper(substr($review->user->name ?? '?', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="fw-semibold">{{ $review->user->name ?? 'Pengguna' }}</span>
                                            <span class="text-warning small">{{ str_repeat('★', $review->rating) }}<span class="text-secondary">{{ str_repeat('★', 5 - $review->rating) }}</span></span>
                                        </div>
                                        <div class="small text-secondary">{{ $review->created_at->diffForHumans() }}</div>
                                        @if($review->comment)
                                            <p class="mt-2 mb-0">{{ $review->comment }}</p>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <p class="text-secondary small mb-0">Belum ada ulasan.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            {{-- SIDEBAR BELI --}}
            <aside class="col-lg-4">
                <div class="card bg-dark-subtle border-secondary rounded-4 position-sticky" style="top: 90px;">
                    <div class="card-body p-4">
                        <div class="small text-secondary">Harga</div>
                        <div class="display-6 fw-bold {{ $application->is_free ? 'text-success' : 'text-info' }}">
                            {{ $application->is_free ? 'Gratis' : 'Rp '.number_format($application->price, 0, ',', '.') }}
                        </div>

                        <div class="mt-4">
                            @auth
                                @if(auth()->user()->role === 'user')
                                    @if($owned)
                                        <a href="{{ route('applications.download', $application->slug) }}"
                                           class="btn btn-get fw-semibold w-100 py-2">
                                            <i class="bi bi-download me-1"></i>{{ $application->is_free ? 'Unduh Gratis' : 'Unduh' }}
                                        </a>
                                        @unless($application->is_free)
                                            <p class="mt-2 mb-0 text-center small text-success">✓ Sudah kamu miliki</p>
                                        @endunless
                                    @elseif($pending)
                                        <form method="POST" action="{{ route('purchases.pay', $pending) }}">
                                            @csrf
                                            <button class="btn btn-warning fw-semibold w-100 py-2">Bayar Sekarang (Simulasi)</button>
                                        </form>
                                        <p class="mt-2 mb-0 text-center small text-secondary">Order: {{ $pending->order_id }}</p>
                                    @else
                                        <form method="POST" action="{{ route('applications.purchase', $application->slug) }}">
                                            @csrf
                                            <button class="btn btn-get fw-semibold w-100 py-2">Beli Sekarang</button>
                                        </form>
                                    @endif
                                @else
                                    <div class="alert alert-secondary small mb-0">Kamu melihat toko sebagai Admin.</div>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-get fw-semibold w-100 py-2">Masuk untuk Melanjutkan</a>
                            @endauth
                        </div>

                        <dl class="row small mt-4 pt-3 mb-0 border-top border-secondary">
                            <dt class="col-6 text-secondary fw-normal">Kategori</dt><dd class="col-6 text-end fw-semibold">{{ $application->category->name ?? '-' }}</dd>
                            <dt class="col-6 text-secondary fw-normal">Versi</dt><dd class="col-6 text-end fw-semibold">{{ $application->version }}</dd>
                            <dt class="col-6 text-secondary fw-normal">Platform</dt><dd class="col-6 text-end fw-semibold">{{ $application->platform }}</dd>
                            <dt class="col-6 text-secondary fw-normal mb-0">Diperbarui</dt><dd class="col-6 text-end fw-semibold mb-0">{{ $application->updated_at->translatedFormat('d M Y') }}</dd>
                        </dl>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-store-layout>
