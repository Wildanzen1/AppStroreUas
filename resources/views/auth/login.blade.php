<x-auth-layout title="Masuk">
    <p class="fs-3 fw-bold mb-0">Masuk ke Open Store</p>

    @if (session('status'))
        <div class="alert alert-success mb-0">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   required autofocus autocomplete="username" placeholder="nama@email.com">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group has-validation">
                <input id="password" type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       required autocomplete="current-password" placeholder="••••••••">
                <button class="btn btn-outline-secondary" type="button" data-toggle-password="#password">Lihat</button>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label small" for="remember">Ingat saya</label>
            </div>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="small link-info link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">Lupa password?</a>
            @endif
        </div>

        <button type="submit" class="btn btn-outline-light">Masuk</button>

        <p class="mt-3 text-center small text-secondary">
            Belum punya akun?
            <a href="{{ route('register') }}" class="fw-semibold link-info link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">Daftar sekarang</a>
        </p>
    </form>
</x-auth-layout>
