<x-auth-layout title="Sign up">
    <p class="fs-3 fw-bold mb-1">Sign up to Open Store</p>
    <p class="text-muted-custom small mb-4">Free, no credit card, no ads.</p>

    <form method="POST" action="{{ route('register') }}" class="os-form">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Username</label>
            <div class="input-group has-validation">
                <span class="input-group-text bg-transparent border-secondary text-muted-custom"><i class="bi bi-person"></i></span>
                <input id="name" type="text" name="name" value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror"
                       required autofocus autocomplete="name" placeholder="Your name">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <div class="input-group has-validation">
                <span class="input-group-text bg-transparent border-secondary text-muted-custom"><i class="bi bi-envelope"></i></span>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       required autocomplete="username" placeholder="name@example.com">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group has-validation">
                <span class="input-group-text bg-transparent border-secondary text-muted-custom"><i class="bi bi-lock"></i></span>
                <input id="password" type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       required autocomplete="new-password" placeholder="At least 8 characters">
                <button class="btn os-input-group-btn" type="button"
                        data-toggle-password="#password,#password_confirmation" aria-label="Show password">
                    <i class="bi bi-eye-slash-fill"></i>
                </button>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Confirm password</label>
            <div class="input-group has-validation">
                <span class="input-group-text bg-transparent border-secondary text-muted-custom"><i class="bi bi-lock-fill"></i></span>
                <input id="password_confirmation" type="password" name="password_confirmation"
                       class="form-control @error('password_confirmation') is-invalid @enderror"
                       required autocomplete="new-password" placeholder="Repeat your password">
                @error('password_confirmation') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <button type="submit" class="btn btn-accent w-100 rounded-pill py-2">
            <i class="bi bi-person-plus me-2"></i>Sign up
        </button>

        <p class="mt-4 text-center small text-muted-custom">
            Already have an account?
            <a href="{{ route('login') }}" class="fw-semibold text-accent text-decoration-none">Sign in now</a>
        </p>
    </form>
</x-auth-layout>
