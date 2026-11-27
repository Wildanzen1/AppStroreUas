@props(['title' => 'Masuk'])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} · {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-slate-800 bg-white">
<div class="min-h-screen lg:grid lg:grid-cols-2">

    {{-- Panel kiri --}}
    <div class="hidden lg:flex relative flex-col justify-between overflow-hidden bg-gradient-to-br from-indigo-600 via-indigo-700 to-violet-800 p-12 text-white">
        <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-white/10 blur-2xl"></div>
        <div class="absolute -bottom-32 -left-20 w-96 h-96 rounded-full bg-violet-400/20 blur-3xl"></div>

        <a href="{{ route('applications.index') }}" class="relative flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-white/15 backdrop-blur flex items-center justify-center font-black text-xl">A</div>
            <span class="text-2xl font-extrabold tracking-tight">AppStore</span>
        </a>

        <div class="relative">
            <h2 class="text-4xl font-extrabold leading-tight tracking-tight">
                Temukan aplikasi terbaik,<br>gratis maupun premium.
            </h2>
            <p class="mt-4 text-indigo-100 max-w-md leading-7">
                Unduh aplikasi favoritmu, beli lisensi premium dengan mudah, dan bagikan ulasanmu.
            </p>

            <div class="mt-8 flex gap-3 text-sm font-semibold">
                <span class="px-4 py-2 rounded-full bg-white/15 backdrop-blur">✓ Aplikasi gratis</span>
                <span class="px-4 py-2 rounded-full bg-white/15 backdrop-blur">✓ Premium</span>
                <span class="px-4 py-2 rounded-full bg-white/15 backdrop-blur">✓ Ulasan</span>
            </div>
        </div>

        <p class="relative text-xs text-indigo-200">© {{ date('Y') }} AppStore · Application Marketplace</p>
    </div>

    {{-- Panel kanan --}}
    <div class="flex items-center justify-center px-6 py-12 sm:px-12 bg-slate-50 lg:bg-white">
        <div class="w-full max-w-md">
            <a href="{{ route('applications.index') }}" class="lg:hidden flex items-center gap-3 mb-8">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 flex items-center justify-center text-white font-black">A</div>
                <span class="text-xl font-extrabold tracking-tight text-slate-900">App<span class="text-indigo-600">Store</span></span>
            </a>

            {{ $slot }}
        </div>
    </div>
</div>
</body>
</html>