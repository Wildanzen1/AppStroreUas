<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>
<body class="bg-dark">
    <div class="container-fluid text-center">
        <div class="row g-0 min-vh-100">
            <div class="col-md-8 p-4 d-flex flex-column justify-content-center align-items-center">
                <img src="{{ asset('img/logo.svg') }}" class="img-fluid" style="max-width: 550px;" alt="Open Store">
            </div>
            <div class="col-md-4 p-5 d-flex flex-column text-light justify-content-center gap-3">
                @auth
                    <a class="btn btn-outline-light" href="{{ route('dashboard') }}" role="button">Dashboard</a>
                @else
                    <a class="btn btn-outline-light" href="{{ route('login') }}" role="button">Masuk</a>
                    @if(Route::has('register'))
                        <p class="mt-3 text-center small text-secondary mb-0">
                            Belum punya akun?
                            <a href="{{ route('register') }}" class="fw-semibold link-info link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">Daftar sekarang</a>
                        </p>
                    @endif
                @endauth
                <a class="btn btn-outline-light" href="{{ route('applications.index') }}" role="button">Lihat Marketplace</a>
            </div>
        </div>
    </div>
</body>
</html>
