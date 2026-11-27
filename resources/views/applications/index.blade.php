<x-store-layout title="Marketplace Aplikasi">

    <div class="min-h-screen bg-slate-50">

        {{-- HERO SECTION --}}
        <section class="relative overflow-hidden bg-gradient-to-br from-slate-950 via-indigo-950 to-violet-950">

            <div class="absolute inset-0 opacity-20"
                 style="background-image: radial-gradient(#818cf8 1px, transparent 1px); background-size: 28px 28px;">
            </div>

            <div class="absolute -top-32 -right-20 w-96 h-96 bg-indigo-500/30 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-40 -left-20 w-96 h-96 bg-violet-500/20 rounded-full blur-3xl"></div>

            <div class="relative max-w-7xl mx-auto px-5 sm:px-8 py-20 lg:py-28">

                <div class="max-w-3xl">

                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-indigo-400/30 bg-white/10 text-indigo-200 text-xs font-bold tracking-widest">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        APPSTORE MARKETPLACE
                    </div>

                    <h1 class="mt-7 text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-tight tracking-tight">
                        Temukan Aplikasi
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-300 to-violet-300">
                            Terbaik
                        </span>
                        untuk Kebutuhanmu.
                    </h1>

                    <p class="mt-6 text-base sm:text-lg text-slate-300 leading-relaxed max-w-2xl">
                        Jelajahi berbagai aplikasi pilihan, mulai dari produktivitas,
                        desain, hingga hiburan. Semua tersedia dalam satu marketplace.
                    </p>

                    {{-- SEARCH --}}
                    {{-- BARU (1): tambah id="market-search" --}}
                    <form id="market-search" action="{{ route('applications.index') }}" method="GET"
                          class="mt-9 flex flex-col sm:flex-row gap-3 max-w-2xl">

                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif

                        @if(request('filter'))
                            <input type="hidden" name="filter" value="{{ request('filter') }}">
                        @endif

                        <div class="relative flex-1">

                            <svg class="absolute left-5 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400"
                                 fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7"/>
                                <path stroke-linecap="round" d="m20 20-4-4"/>
                            </svg>

                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Cari aplikasi favoritmu..."
                                class="w-full pl-14 pr-5 py-4 rounded-2xl bg-white text-slate-800 placeholder-slate-400 border border-white/20 shadow-xl outline-none focus:ring-4 focus:ring-indigo-400/30 transition"
                            >
                        </div>

                        <button type="submit"
                                class="px-8 py-4 rounded-2xl bg-indigo-500 hover:bg-indigo-400 text-white font-bold shadow-xl shadow-indigo-950/30 transition duration-200 hover:-translate-y-0.5">
                            Cari Aplikasi
                        </button>

                    </form>

                    <div class="mt-6 flex flex-wrap items-center gap-5 text-sm text-slate-400">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                            </svg>
                            Aplikasi pilihan
                        </span>

                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                            </svg>
                            Gratis dan Premium
                        </span>
                    </div>

                </div>
            </div>
        </section>


        {{-- MARKETPLACE CONTENT --}}
        <section class="max-w-7xl mx-auto px-5 sm:px-8 py-12 lg:py-16">

            {{-- BARU (2): pembungkus area yang di-update tanpa reload --}}
            <div id="market-results" class="transition-opacity duration-200">

            {{-- FILTER --}}
            @php
                $chip = fn ($on) =>
                    'inline-flex items-center px-5 py-2.5 rounded-xl text-sm font-semibold transition duration-200 '
                    . ($on
                        ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200'
                        : 'bg-white border border-slate-200 text-slate-600 hover:border-indigo-400 hover:text-indigo-600 hover:bg-indigo-50');
            @endphp

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-10">

                <div>
                    <p class="text-xs font-bold text-indigo-600 tracking-widest uppercase">
                        Explore Marketplace
                    </p>

                    <h2 class="text-3xl font-extrabold text-slate-900 mt-2">
                        Jelajahi Aplikasi
                    </h2>

                    <p class="text-sm text-slate-500 mt-2">
                        Temukan software terbaik sesuai kebutuhanmu.
                    </p>
                </div>

                <div class="text-sm text-slate-500">
                    Menampilkan
                    <span class="font-bold text-slate-900">{{ $applications->total() }}</span>
                    aplikasi
                </div>

            </div>


            {{-- FILTER CATEGORY --}}
            <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 shadow-sm mb-10">

                <div class="flex items-center gap-2 mb-4">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M7 12h10m-7 6h4"/>
                    </svg>

                    <span class="font-bold text-slate-800 text-sm">
                        Filter Aplikasi
                    </span>
                </div>

                <div class="flex flex-wrap gap-2.5">

                    <a href="{{ route('applications.index', array_filter(['search' => request('search')])) }}"
                       class="{{ $chip(!request('filter') && !request('category')) }}">
                        Semua
                    </a>

                    <a href="{{ route('applications.index', ['filter' => 'free', 'search' => request('search')]) }}"
                       class="{{ $chip(request('filter') === 'free') }}">
                        Gratis
                    </a>

                    <a href="{{ route('applications.index', ['filter' => 'premium', 'search' => request('search')]) }}"
                       class="{{ $chip(request('filter') === 'premium') }}">
                        Premium
                    </a>

                    @foreach($categories as $category)

                        <a href="{{ route('applications.index', ['category' => $category->slug, 'search' => request('search')]) }}"
                           class="{{ $chip(request('category') === $category->slug) }}">
                            {{ $category->name }}
                        </a>

                    @endforeach

                </div>
            </div>


            {{-- APPLICATION GRID --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

                @forelse($applications as $app)

                    <a href="{{ route('applications.show', $app->slug) }}"
                       class="group bg-white rounded-2xl border border-slate-200 overflow-hidden hover:border-indigo-300 hover:shadow-xl hover:shadow-indigo-100/60 hover:-translate-y-1 transition-all duration-300 flex flex-col">

                        {{-- IMAGE --}}
                        <div class="relative h-48 overflow-hidden bg-slate-100">

                            @if($app->cover_image)

                                <img src="{{ asset('storage/'.$app->cover_image) }}"
                                     alt="{{ $app->name }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">

                            @else

                                <div class="w-full h-full bg-gradient-to-br from-indigo-500 to-violet-700 flex items-center justify-center">
                                    <span class="text-7xl font-black text-white/90">
                                        {{ strtoupper(substr($app->name, 0, 1)) }}
                                    </span>
                                </div>

                            @endif

                            {{-- BADGE --}}
                            <div class="absolute top-4 left-4">
                                <span class="px-3 py-1.5 rounded-lg text-[10px] font-extrabold tracking-wider shadow-md
                                    {{ $app->is_free ? 'bg-emerald-500 text-white' : 'bg-amber-400 text-slate-950' }}">
                                    {{ $app->is_free ? 'FREE' : 'PREMIUM' }}
                                </span>
                            </div>

                        </div>


                        {{-- CARD BODY --}}
                        <div class="p-5 flex flex-col flex-1">

                            <div class="flex items-center justify-between gap-2">

                                <span class="text-xs font-bold text-indigo-600 uppercase tracking-wide truncate">
                                    {{ $app->category->name ?? 'Lainnya' }}
                                </span>

                                <span class="text-xs text-slate-400 whitespace-nowrap">
                                    {{ $app->platform }}
                                </span>

                            </div>

                            <h3 class="mt-3 text-lg font-extrabold text-slate-900 group-hover:text-indigo-600 transition line-clamp-1">
                                {{ $app->name }}
                            </h3>

                            <p class="text-xs text-slate-400 mt-1">
                                By {{ $app->developer ?? 'Unknown Developer' }}
                            </p>

                            <p class="text-sm text-slate-500 mt-4 leading-relaxed line-clamp-2 flex-1">
                                {{ $app->short_description }}
                            </p>


                            {{-- CARD FOOTER --}}
                            <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between gap-3">

                                <div>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">
                                        Harga
                                    </p>

                                    <p class="text-base font-extrabold text-slate-900 mt-1">
                                        {{ $app->is_free ? 'Gratis' : 'Rp '.number_format($app->price, 0, ',', '.') }}
                                    </p>
                                </div>

                                <div class="flex items-center gap-1.5 text-xs font-semibold text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5m-5 5V3"/>
                                    </svg>

                                    {{ number_format($app->downloads_count) }}
                                </div>

                            </div>

                        </div>

                    </a>

                @empty

                    <div class="col-span-full bg-white border border-slate-200 rounded-2xl p-16 text-center">

                        <div class="w-16 h-16 mx-auto rounded-2xl bg-indigo-50 flex items-center justify-center">
                            <svg class="w-8 h-8 text-indigo-500" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7"/>
                                <path stroke-linecap="round" d="m20 20-4-4"/>
                            </svg>
                        </div>

                        <h3 class="mt-5 text-xl font-extrabold text-slate-900">
                            Aplikasi Tidak Ditemukan
                        </h3>

                        <p class="text-sm text-slate-500 mt-2">
                            Coba gunakan kata kunci atau kategori lainnya.
                        </p>

                        <a href="{{ route('applications.index') }}"
                           class="inline-flex mt-6 px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold transition">
                            Lihat Semua Aplikasi
                        </a>

                    </div>

                @endforelse

            </div>


            {{-- PAGINATION --}}
            <div class="mt-12">
                {{ $applications->withQueryString()->links() }}
            </div>

            </div>
            {{-- BARU (3): penutup market-results --}}

        </section>

    </div>

</x-store-layout>