@props(['title' => 'Sign in'])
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
<body class="bg-dark">
    <div class="container-fluid">
        <div class="row g-0 min-vh-100">
            <!-- Brand panel -->
            <div class="col-md-7 col-lg-8 p-4 p-lg-5 d-flex flex-column auth-hero">
                <a href="{{ route('applications.index') }}" class="mb-4" aria-label="Back to home">
                    <img src="{{ asset('img/logo.svg') }}" class="img-fluid" style="max-width:260px;" alt="Open Store">
                </a>
                <div class="my-auto text-center text-light">
                    <img src="{{ asset('img/logo.svg') }}" class="img-fluid" style="max-width:520px;" alt="Open Store">
                    <p class="text-muted-custom mt-4 fs-5">Discover, install, and enjoy curated open source apps.</p>
                    <a href="{{ route('applications.index') }}" class="btn btn-sm btn-outline-accent rounded-pill mt-2">
                        <i class="bi bi-arrow-left me-1"></i>Back to store
                    </a>
                </div>
            </div>

            <!-- Form panel -->
            <div class="col-md-5 col-lg-4 p-4 p-lg-5 d-flex flex-column justify-content-center text-light bg-dark border-start border-secondary">
                <a href="{{ route('applications.index') }}" class="d-md-none mb-4">
                    <img src="{{ asset('img/logo_1.svg') }}" style="max-width:150px;" alt="Open Store">
                </a>
                {{ $slot }}
            </div>
        </div>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script>
        document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const input = document.querySelector(btn.dataset.togglePassword);
                if (!input) return;
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                const icon = btn.querySelector('i');
                if (icon) icon.className = 'bi ' + (show ? 'bi-eye-slash-fill' : 'bi-eye-fill');
                btn.setAttribute('aria-label', show ? 'Show password' : 'Hide password');
            });
        });
    </script>
</body>
</html>
