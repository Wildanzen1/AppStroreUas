@props(['title' => null])
@php
    $navCategories = \App\Models\Category::where('is_active', true)->orderBy('name')->get();
@endphp
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title.' · ' : '' }}{{ config('app.name') }}</title>

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .btn-get { background-color: #5EEAD4; color: #111827; border: 0; }
        .btn-get:hover, .btn-get:focus { background-color: #2dd4bf; color: #111827; }
        .nav-pills .nav-link.active { background-color: #5EEAD4; color: #111827; font-weight: 600; }
        .nav-pills .nav-link { color: #adb5bd; }
        .nav-pills .nav-link:hover:not(.active) { color: #fff; }
        .clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        #market-results { transition: opacity .2s; }
        .card-app { transition: transform .2s, border-color .2s; }
        .card-app:hover { transform: translateY(-4px); border-color: #5EEAD4 !important; }
    </style>
</head>
<body class="bg-dark d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg bg-dark-subtle sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('applications.index') }}">
                <img src="{{ asset('img/logo_1.svg') }}" width="160" alt="Open Store">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
                    aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav mb-2 mb-lg-0">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Kategori
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('applications.index') }}">Semua</a></li>
                            @foreach($navCategories as $cat)
                                <li><a class="dropdown-item" href="{{ route('applications.index', ['category' => $cat->slug]) }}">{{ $cat->name }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                </ul>

                {{-- id="market-search" dipakai public/js/market.js (pencarian tanpa reload di halaman marketplace) --}}
                <form id="market-search" class="d-flex mx-auto my-2 my-lg-0" style="width:100%;max-width:500px;"
                      role="search" action="{{ route('applications.index') }}" method="GET">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    @if(request('filter'))
                        <input type="hidden" name="filter" value="{{ request('filter') }}">
                    @endif
                    <input class="form-control me-2" type="search" name="search" value="{{ request('search') }}"
                           placeholder="Cari aplikasi..." aria-label="Cari">
                    <button class="btn btn-outline-light" type="submit">Cari</button>
                </form>

                <div class="d-flex gap-2 ms-lg-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-light">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-get fw-semibold">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light">Masuk</a>
                        @if(Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-get fw-semibold">Daftar</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">{{ $slot }}</main>

    <footer class="border-top border-secondary mt-5 py-4 text-secondary small">
        <div class="container d-flex flex-column flex-sm-row justify-content-between gap-2">
            <span>© {{ date('Y') }} {{ config('app.name') }}. Marketplace aplikasi gratis &amp; premium.</span>
            <span>Dibuat dengan Laravel &amp; Bootstrap</span>
        </div>
    </footer>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/market.js') }}"></script>
</body>
</html>
