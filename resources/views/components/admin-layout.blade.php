@props(['title' => 'Admin'])
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body class="bg-dark d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg os-navbar">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}" aria-label="Open Store — Admin">
                <img src="{{ asset('img/logo_1.svg') }}" alt="Open Store">
            </a>
            <span class="badge rounded-pill bg-accent">Admin</span>
            <div class="d-flex gap-2 ms-auto">
                <a href="{{ route('applications.index') }}" class="btn btn-sm btn-outline-accent">Store</a>
                <span class="text-muted-custom small align-self-center d-none d-sm-inline">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-accent">Sign out</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 container my-5">{{ $slot }}</main>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
