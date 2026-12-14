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
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="bg-dark d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg os-navbar">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}" aria-label="Open Store — Admin">
                <img src="{{ asset('img/logo_1.svg') }}" alt="Open Store">
            </a>
            <span class="badge rounded-pill bg-accent">Admin</span>
            <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin"
                    aria-controls="navbarAdmin" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarAdmin">
                <ul class="navbar-nav ms-lg-3">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard', 'admin.applications.edit') ? 'active' : '' }}"
                           href="{{ route('admin.dashboard') }}">Apps</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.applications.create') ? 'active' : '' }}"
                           href="{{ route('admin.applications.create') }}">Add app</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
                           href="{{ route('admin.categories.index') }}">Categories</a>
                    </li>
                </ul>
                <div class="d-flex gap-2 ms-auto mt-2 mt-lg-0">
                    <a href="{{ route('applications.index') }}" class="btn btn-sm btn-outline-accent">Store</a>
                    <span class="text-muted-custom small align-self-center d-none d-sm-inline">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-accent">Sign out</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 container my-5">
        @if(session('success'))
            <div class="alert alert-success border-0">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger border-0">{{ session('error') }}</div>
        @endif

        {{ $slot }}
    </main>

    {{-- Konfirmasi hapus, dipakai semua tombol data-delete-url --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content os-highlight-box">
                <div class="modal-header border-secondary">
                    <h2 class="modal-title fs-5 section-title" id="deleteModalTitle">Delete item</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-muted-custom">
                    Delete <strong class="text-white" data-delete-target></strong>? This cannot be undone.
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-sm btn-outline-accent" data-bs-dismiss="modal">Cancel</button>
                    <form method="POST" data-delete-form>
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script>
        document.getElementById('deleteModal').addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            this.querySelector('[data-delete-target]').textContent = button.dataset.deleteName;
            this.querySelector('[data-delete-form]').action = button.dataset.deleteUrl;
        });
    </script>
</body>
</html>
