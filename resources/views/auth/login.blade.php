<x-auth-layout title="Sign in">
    <p class="fs-3 fw-bold mb-1">Sign in to Open Store</p>
    <p class="text-muted-custom small mb-4">Sign in to save your favorite apps.</p>

    @if (session('status'))
        <div class="alert alert-success border-0 small">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="os-form">
        @csrf
        @if($redirect ?? null)
            <input type="hidden" name="redirect" value="{{ $redirect }}">
        @endif

        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <div class="input-group has-validation">
                <span class="input-group-text bg-transparent border-secondary text-muted-custom"><i class="bi bi-envelope"></i></span>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       required autofocus autocomplete="username" placeholder="name@example.com">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group has-validation">
                <span class="input-group-text bg-transparent border-secondary text-muted-custom"><i class="bi bi-lock"></i></span>
                <input id="password" type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       required autocomplete="current-password" placeholder="At least 6 characters">
                <button class="btn os-input-group-btn" type="button" data-toggle-password="#password" aria-label="Show password">
                    <i class="bi bi-eye-slash-fill"></i>
                </button>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4 small">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label text-muted-custom" for="remember">Remember me</label>
            </div>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-accent text-decoration-none">Forgot password?</a>
            @endif
        </div>

        <button type="submit" class="btn btn-accent w-100 rounded-pill py-2">
            <i class="bi bi-box-arrow-in-right me-2"></i>Sign in
        </button>

        <p class="mt-4 text-center small text-muted-custom">
            Don't have an account?
            <a href="{{ route('register') }}" class="fw-semibold text-accent text-decoration-none">Sign up now</a>
        </p>
    </form>
</x-auth-layout>
