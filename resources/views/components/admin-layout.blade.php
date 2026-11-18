@props(['title' => 'Dashboard'])
@php
    $menu = [
        ['admin.dashboard', 'Dashboard', 'admin.dashboard', 'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10'],
        ['admin.applications.index', 'Aplikasi', 'admin.applications.*', 'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z'],
        ['admin.categories.index', 'Kategori', 'admin.categories.*', 'M7 3h5a2 2 0 011.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4zM7 7h.01'],
        ['applications.index', 'Lihat Toko', 'x', 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} · {{ config('app.name') }} Admin</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-800">
<div x-data="{ sidebar: false }" class="min-h-screen lg:flex">

    {{-- Overlay mobile --}}
    <div x-show="sidebar" x-cloak @click="sidebar = false"
         class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden"></div>

    {{-- Sidebar --}}
    <aside :class="sidebar ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-40 w-64 flex flex-col bg-slate-900 text-slate-300 transition-transform lg:static lg:translate-x-0">
        <div class="h-16 flex items-center gap-3 px-6 border-b border-slate-800">
            <div class="w-9 h-9 rounded-xl bg-indigo-600 flex items-center justify-center text-white font-bold">A</div>
            <span class="text-white font-bold tracking-tight">AppStore Admin</span>
        </div>

        <nav class="flex-1 p-4 space-y-1">
            @foreach($menu as [$route, $label, $pattern, $icon])
                @php $active = request()->routeIs($pattern); @endphp
                <a href="{{ route($route) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
                   {{ $active ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/>
                    </svg>
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <div class="p-4 border-t border-slate-800">
            <p class="text-sm text-white font-medium truncate">{{ auth()->user()->name }}</p>
            <p class="text-xs text-slate-400 truncate">{{ auth()->user()->email }}</p>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button class="text-xs text-slate-400 hover:text-white">Keluar →</button>
            </form>
        </div>
    </aside>

    {{-- Konten --}}
    <div class="flex-1 min-w-0">
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 sm:px-8">
            <div class="flex items-center gap-3">
                <button @click="sidebar = true" class="lg:hidden p-2 -ml-2 text-slate-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h1 class="text-lg font-bold text-slate-900">{{ $title }}</h1>
            </div>
            @isset($actions) <div>{{ $actions }}</div> @endisset
        </header>

        <main class="p-4 sm:p-8">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" class="mb-6 flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    <span>{{ session('success') }}</span>
                    <button @click="show = false" class="text-emerald-600">✕</button>
                </div>
            @endif
            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" class="mb-6 flex items-center justify-between rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <span>{{ session('error') }}</span>
                    <button @click="show = false" class="text-red-600">✕</button>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>