@props(['title' => 'Masuk'])
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <style>
        .btn-get { background-color: #5EEAD4; color: #111827; border: 0; }
        .btn-get:hover, .btn-get:focus { background-color: #2dd4bf; color: #111827; }
    </style>
</head>
<body class="bg-dark">
    <div class="container-fluid">
        <div class="row g-0 min-vh-100">

            {{-- Panel kiri: logo besar (desktop) --}}
            <div class="col-md-8 p-4 d-none d-md-flex flex-column justify-content-center align-items-center">
                <a href="{{ route('applications.index') }}">
                    <img src="{{ asset('img/logo.svg') }}" class="img-fluid" style="max-width: 550px;" alt="Open Store">
                </a>
            </div>

            {{-- Panel kanan: form --}}
            <div class="col-md-4 p-4 p-md-5 d-flex flex-column text-light justify-content-center gap-3">
                <a href="{{ route('applications.index') }}" class="d-md-none mb-2">
                    <img src="{{ asset('img/logo_1.svg') }}" width="180" alt="Open Store">
                </a>

                {{ $slot }}
            </div>

        </div>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script>
        // Tombol "Lihat/Sembunyi" password: data-toggle-password="#id1,#id2"
        document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var inputs = document.querySelectorAll(btn.dataset.togglePassword);
                var show = inputs[0] && inputs[0].type === 'password';
                inputs.forEach(function (i) { i.type = show ? 'text' : 'password'; });
                btn.textContent = show ? 'Sembunyi' : 'Lihat';
            });
        });
    </script>
</body>
</html>
