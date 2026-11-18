<x-store-layout :title="$application->name">
    @php
        $avg = $application->reviews->avg('rating');
        $count = $application->reviews->count();
    @endphp

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <nav class="text-sm text-slate-500 mb-6">
            <a href="{{ route('applications.index') }}" class="hover:text-indigo-600">Marketplace</a>
            <span class="mx-2">/</span>
            <span>{{ $application->category->name ?? 'Lainnya' }}</span>
            <span class="mx-2">/</span>
            <span class="text-slate-800 font-medium">{{ $application->name }}</span>
        </nav>

        <div class="grid lg:grid-cols-3 gap-8">

            {{-- Konten --}}
            <div class="lg:col-span-2 space-y-8">

                <div class="flex flex-col sm:flex-row gap-6 items-start">
                    @if($application->cover_image)
                        <img src="{{ asset('storage/'.$application->cover_image) }}" alt="{{ $application->name }}"
                             class="w-28 h-28 rounded-3xl object-cover shadow-md">
                    @else
                        <div class="w-28 h-28 rounded-3xl bg-gradient-to-br from-indigo-500 to-violet-600 shadow-md flex items-center justify-center text-5xl font-extrabold text-white">
                            {{ strtoupper(substr($application->name, 0, 1)) }}
                        </div>
                    @endif

                    <div>
                        <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full">
                            {{ $application->category->name ?? 'Lainnya' }}
                        </span>
                        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-3 tracking-tight">{{ $application->name }}</h1>
                        <p class="text-slate-500 mt-1">{{ $application->developer ?? 'Unknown developer' }}</p>
                        @if($application->short_description)
                            <p class="text-slate-600 mt-3">{{ $application->short_description }}</p>
                        @endif
                    </div>
                </div>

                {{-- Statistik --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 bg-white border border-slate-200 rounded-2xl divide-x divide-slate-100 shadow-sm">
                    <div class="p-5 text-center">
                        <p class="text-xl font-extrabold text-slate-900">{{ $avg ? number_format($avg, 1) : '–' }} <span class="text-amber-400">★</span></p>
                        <p class="text-xs text-slate-500 mt-1">{{ $count }} ulasan</p>
                    </div>
                    <div class="p-5 text-center">
                        <p class="text-xl font-extrabold text-slate-900">{{ number_format($application->downloads_count) }}</p>
                        <p class="text-xs text-slate-500 mt-1">Unduhan</p>
                    </div>
                    <div class="p-5 text-center">
                        <p class="text-xl font-extrabold text-slate-900">v{{ $application->version }}</p>
                        <p class="text-xs text-slate-500 mt-1">Versi</p>
                    </div>
                    <div class="p-5 text-center">
                        <p class="text-xl font-extrabold text-slate-900">{{ $application->platform }}</p>
                        <p class="text-xs text-slate-500 mt-1">Platform</p>
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8">
                    <h2 class="text-xl font-extrabold text-slate-900">Tentang aplikasi ini</h2>
                    <div class="mt-4 text-slate-600 leading-7 whitespace-pre-line">{{ $application->description ?? $application->short_description }}</div>
                </div>

                {{-- Ulasan --}}
                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8">
                    <h2 class="text-xl font-extrabold text-slate-900">Ulasan pengguna</h2>

                    <div class="mt-6 space-y-6">
                        @forelse($application->reviews->sortByDesc('created_at') as $review)
                            <div class="flex gap-4">
                                <div class="w-10 h-10 shrink-0 rounded-full bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center">
                                    {{ strtoupper(substr($review->user->name ?? '?', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <p class="font-semibold text-slate-900">{{ $review->user->name ?? 'Pengguna' }}</p>
                                        <span class="text-amber-400 text-sm">{{ str_repeat('★', $review->rating) }}<span class="text-slate-200">{{ str_repeat('★', 5 - $review->rating) }}</span></span>
                                    </div>
                                    <p class="text-xs text-slate-400">{{ $review->created_at->diffForHumans() }}</p>
                                    @if($review->comment)
                                        <p class="text-slate-600 mt-2">{{ $review->comment }}</p>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-slate-500 text-sm">Belum ada ulasan.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Sidebar beli --}}
            <aside>
                <div class="lg:sticky lg:top-24 bg-white border border-slate-200 rounded-2xl shadow-sm p-6">
                    <p class="text-sm text-slate-500">Harga</p>
                    <p class="text-4xl font-extrabold mt-1 {{ $application->is_free ? 'text-emerald-600' : 'text-indigo-600' }}">
                        {{ $application->is_free ? 'Gratis' : 'Rp '.number_format($application->price, 0, ',', '.') }}
                    </p>

                    <div class="mt-6">
                        @auth
                            @if(auth()->user()->role === 'user')
                                <button disabled class="w-full py-3.5 rounded-xl bg-indigo-600 text-white font-bold opacity-60 cursor-not-allowed">
                                    {{ $application->is_free ? 'Unduh Gratis' : 'Beli Sekarang' }}
                                </button>
                            @else
                                <p class="text-sm text-slate-500 bg-slate-50 rounded-xl p-4">Kamu melihat toko sebagai Admin.</p>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="block text-center w-full py-3.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold">
                                Masuk untuk Melanjutkan
                            </a>
                        @endauth
                    </div>

                    <dl class="mt-6 pt-6 border-t border-slate-100 space-y-3 text-sm">
                        <div class="flex justify-between"><dt class="text-slate-500">Kategori</dt><dd class="font-semibold">{{ $application->category->name ?? '-' }}</dd></div>
                        <div class="flex justify-between"><dt class="text-slate-500">Versi</dt><dd class="font-semibold">{{ $application->version }}</dd></div>
                        <div class="flex justify-between"><dt class="text-slate-500">Platform</dt><dd class="font-semibold">{{ $application->platform }}</dd></div>
                        <div class="flex justify-between"><dt class="text-slate-500">Diperbarui</dt><dd class="font-semibold">{{ $application->updated_at->translatedFormat('d M Y') }}</dd></div>
                    </dl>
                </div>
            </aside>
        </div>
    </div>
</x-store-layout>