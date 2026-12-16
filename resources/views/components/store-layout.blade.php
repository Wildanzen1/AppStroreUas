@props(['title' => null])
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title.' — ' : '' }}{{ config('app.name') }}</title>

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body class="bg-dark d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg os-navbar">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('applications.index') }}" aria-label="Open Store — Home">
                <img src="{{ asset('img/logo_1.svg') }}" alt="Open Store">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
                    aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-lg-3 mt-2 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('applications.*') ? 'active fw-semibold' : '' }}"
                           href="{{ route('applications.index') }}">Apps</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('search') ? 'active fw-semibold' : '' }}"
                           href="{{ route('search') }}">Browse</a>
                    </li>
                </ul>

                @unless(request()->routeIs('search'))
                    <form class="mx-auto my-2 my-lg-0 position-relative" id="global-search-form" style="width:100%;max-width:500px;"
                          role="search" action="{{ route('search') }}" method="GET">
                        <div class="d-flex">
                            <input class="form-control me-2" id="search-input" name="q" type="search" autocomplete="off"
                                   value="{{ request('q') }}" placeholder="Search apps..." aria-label="Search apps"
                                   data-suggest-url="{{ route('search.suggest') }}">
                            <button class="btn btn-outline-accent" type="submit" aria-label="Search"><i class="bi bi-search"></i></button>
                        </div>
                        <div class="search-suggestions d-none" id="search-suggest"></div>
                    </form>
                @endunless

                <div class="d-flex gap-2 mt-2 mt-lg-0 ms-auto">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-accent">{{ auth()->user()->name }}</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-accent">Sign out</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sm btn-outline-accent">Sign in</a>
                        <a href="{{ route('register') }}" class="btn btn-sm btn-accent">Sign up</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">{{ $slot }}</main>

    <footer class="os-footer mt-auto">
        <div class="container py-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <div class="d-flex align-items-center gap-2">
                    <img src="{{ asset('img/logo_1.svg') }}" alt="Open Store" style="height:24px;width:auto;">
                    <span class="text-muted-custom small">• Free &amp; Open-Source App Catalog</span>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-3 small">
                    <a href="{{ route('applications.index') }}" class="os-footer-link">Explore</a>
                    <a href="{{ route('search') }}" class="os-footer-link">Search</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="os-footer-link">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="os-footer-link">Sign in</a>
                    @endauth
                </div>
                <div class="text-muted-custom small">
                    &copy; {{ date('Y') }} Open Store &middot; UAS PBP
                </div>
            </div>
        </div>
    </footer>

    <x-ai-chat-widget />

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/suggest.js') }}"></script>
    <script src="{{ asset('js/assistant.js') }}"></script>
</body>
</html>
