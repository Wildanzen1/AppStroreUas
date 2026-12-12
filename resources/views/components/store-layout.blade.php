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
                @unless(request()->routeIs('search'))
                    <form class="d-flex mx-auto my-2 my-lg-0" style="width:100%;max-width:500px;" role="search"
                          action="{{ route('search') }}" method="GET">
                        <div class="position-relative w-100">
                            <input id="search-input" class="form-control" type="search" name="q" value="{{ request('q') }}"
                                   placeholder="Search apps..." aria-label="Search apps" autocomplete="off"
                                   data-suggest-url="{{ route('search.suggest') }}">
                            <div id="search-suggest" class="os-suggest position-absolute w-100 shadow d-none"
                                 role="listbox"></div>
                        </div>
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

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/suggest.js') }}"></script>
</body>
</html>