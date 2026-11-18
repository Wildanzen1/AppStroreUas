
<x-app-layout>

    {{-- HEADER --}}
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-indigo-600">
                User Dashboard
            </p>

            <h2 class="text-2xl font-extrabold text-slate-900 mt-2">
                Dashboard Saya
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                Selamat datang, {{ Auth::user()->name }}.
                Temukan aplikasi favoritmu!
            </p>
        </div>
    </x-slot>


    {{-- MAIN CONTENT --}}
    <div class="min-h-screen bg-slate-50 py-8">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">


            {{-- STATISTIK --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

                {{-- Aplikasi Dimiliki --}}
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold text-slate-500">
                            Aplikasi Dimiliki
                        </p>

                        <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <rect x="4" y="3" width="16" height="18" rx="2"/>
                                <path stroke-linecap="round" d="M9 7h6M9 17h6"/>
                            </svg>
                        </div>
                    </div>

                    <h3 class="text-3xl font-extrabold text-slate-900 mt-4">
                        {{ $totalOwnedApplications ?? 0 }}
                    </h3>

                    <p class="text-xs text-slate-400 mt-2">
                        Total aplikasi yang tersedia untukmu
                    </p>
                </div>


                {{-- Pembelian Berhasil --}}
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold text-slate-500">
                            Pembelian Berhasil
                        </p>

                        <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                            </svg>
                        </div>
                    </div>

                    <h3 class="text-3xl font-extrabold text-emerald-600 mt-4">
                        {{ $totalPurchases ?? 0 }}
                    </h3>

                    <p class="text-xs text-slate-400 mt-2">
                        Total transaksi berhasil
                    </p>
                </div>


                {{-- Pending --}}
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold text-slate-500">
                            Menunggu Pembayaran
                        </p>

                        <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" d="M12 7v5l3 2"/>
                            </svg>
                        </div>
                    </div>

                    <h3 class="text-3xl font-extrabold text-amber-500 mt-4">
                        {{ $pendingPurchases ?? 0 }}
                    </h3>

                    <p class="text-xs text-slate-400 mt-2">
                        Transaksi menunggu pembayaran
                    </p>
                </div>

            </div>


            {{-- MARKETPLACE BANNER --}}
            <div class="relative overflow-hidden mt-8 rounded-3xl bg-gradient-to-br from-indigo-600 via-indigo-700 to-violet-800 p-8 sm:p-10">

                <div class="absolute -right-20 -top-24 w-80 h-80 rounded-full bg-white/10 blur-3xl"></div>
                <div class="absolute -bottom-32 right-40 w-72 h-72 rounded-full bg-violet-300/20 blur-3xl"></div>

                <div class="relative max-w-2xl">

                    <p class="text-indigo-200 text-xs font-bold tracking-widest">
                        APPSTORE MARKETPLACE
                    </p>

                    <h2 class="text-3xl sm:text-4xl font-extrabold text-white mt-4 leading-tight">
                        Temukan Aplikasi Terbaik untuk Anda
                    </h2>

                    <p class="text-indigo-100 mt-4 leading-relaxed">
                        Jelajahi berbagai aplikasi gratis dan premium
                        dengan mudah melalui satu platform.
                    </p>

                    <a href="{{ route('applications.index') }}"
                       class="inline-flex items-center gap-2 mt-7 px-6 py-3.5 bg-white text-indigo-700 rounded-xl font-bold text-sm hover:bg-indigo-50 hover:-translate-y-0.5 transition shadow-lg">

                        Jelajahi Aplikasi

                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7"/>
                        </svg>

                    </a>

                </div>
            </div>


            {{-- APLIKASI MILIK USER --}}
            <div class="mt-10">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">

                    <div>
                        <h3 class="text-xl font-extrabold text-slate-900">
                            Aplikasi Saya
                        </h3>

                        <p class="text-sm text-slate-500 mt-1">
                            Aplikasi gratis dan premium yang telah dimiliki.
                        </p>
                    </div>

                    <a href="{{ route('applications.index') }}"
                       class="text-indigo-600 font-bold text-sm hover:text-indigo-800 transition">
                        Lihat Semua →
                    </a>

                </div>


                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                    @if(isset($ownedApplications) && $ownedApplications->count() > 0)

                        @foreach($ownedApplications as $application)

                            <div class="bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-lg hover:-translate-y-1 transition duration-300">

                                {{-- COVER --}}
                                @if($application->cover_image)

                                    <img
                                        src="{{ asset('storage/' . $application->cover_image) }}"
                                        alt="{{ $application->name }}"
                                        class="w-full h-44 object-cover"
                                    >

                                @else

                                    <div class="w-full h-44 bg-gradient-to-br from-indigo-500 to-violet-700 flex items-center justify-center">
                                        <span class="text-6xl font-extrabold text-white">
                                            {{ strtoupper(substr($application->name, 0, 1)) }}
                                        </span>
                                    </div>

                                @endif


                                {{-- INFORMATION --}}
                                <div class="p-5">

                                    <div class="flex justify-between items-center gap-3">

                                        <h4 class="font-extrabold text-slate-900 truncate">
                                            {{ $application->name }}
                                        </h4>

                                        <span class="shrink-0 text-xs px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 font-bold">
                                            Dimiliki
                                        </span>

                                    </div>

                                    <p class="text-xs text-indigo-600 font-semibold mt-2">
                                        {{ $application->category->name ?? 'Tanpa kategori' }}
                                    </p>

                                    <p class="text-sm text-slate-500 mt-3 line-clamp-2">
                                        {{ $application->short_description }}
                                    </p>

                                    <a href="{{ route('applications.show', $application->slug) }}"
                                       class="block text-center bg-slate-900 hover:bg-indigo-600 text-white py-3 rounded-xl mt-5 text-sm font-bold transition">
                                        Lihat Detail
                                    </a>

                                </div>

                            </div>

                        @endforeach

                    @else

                        <div class="col-span-full bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">

                            <div class="w-16 h-16 mx-auto rounded-2xl bg-indigo-50 flex items-center justify-center">
                                <svg class="w-8 h-8 text-indigo-500" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                    <rect x="4" y="3" width="16" height="18" rx="2"/>
                                    <path stroke-linecap="round" d="M9 8h6M9 12h6"/>
                                </svg>
                            </div>

                            <h4 class="font-extrabold text-slate-900 mt-5">
                                Belum Ada Aplikasi
                            </h4>

                            <p class="text-slate-500 text-sm mt-2">
                                Mulai jelajahi marketplace dan temukan aplikasi favoritmu.
                            </p>

                            <a href="{{ route('applications.index') }}"
                               class="inline-flex mt-6 bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl text-sm font-bold transition">
                                Cari Aplikasi
                            </a>

                        </div>

                    @endif

                </div>

            </div>


            {{-- RIWAYAT PEMBELIAN --}}
            <div class="mt-10 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

                <div class="p-6 border-b border-slate-100">

                    <h3 class="text-lg font-extrabold text-slate-900">
                        Riwayat Pembelian
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Daftar transaksi aplikasi yang pernah kamu lakukan.
                    </p>

                </div>


                <div class="overflow-x-auto">

                    <table class="w-full text-sm text-left">

                        <thead class="bg-slate-50 text-slate-500">

                            <tr>
                                <th class="px-6 py-4 font-semibold">Order ID</th>
                                <th class="px-6 py-4 font-semibold">Aplikasi</th>
                                <th class="px-6 py-4 font-semibold">Harga</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                                <th class="px-6 py-4 font-semibold">Tanggal</th>
                            </tr>

                        </thead>


                        <tbody class="divide-y divide-slate-100">

                            @if(isset($recentPurchases) && $recentPurchases->count() > 0)

                                @foreach($recentPurchases as $purchase)

                                    <tr class="hover:bg-slate-50 transition">

                                        <td class="px-6 py-4 font-semibold text-slate-700 whitespace-nowrap">
                                            {{ $purchase->order_id }}
                                        </td>

                                        <td class="px-6 py-4 text-slate-700">
                                            {{ $purchase->application->name ?? 'Aplikasi dihapus' }}
                                        </td>

                                        <td class="px-6 py-4 font-semibold text-slate-800 whitespace-nowrap">
                                            Rp {{ number_format($purchase->gross_amount, 0, ',', '.') }}
                                        </td>

                                        <td class="px-6 py-4">

                                            @if($purchase->status === 'paid')

                                                <span class="px-3 py-1.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700">
                                                    Berhasil
                                                </span>

                                            @elseif($purchase->status === 'pending')

                                                <span class="px-3 py-1.5 rounded-full text-xs font-bold bg-amber-50 text-amber-700">
                                                    Pending
                                                </span>

                                            @else

                                                <span class="px-3 py-1.5 rounded-full text-xs font-bold bg-slate-100 text-slate-600">
                                                    {{ ucfirst($purchase->status) }}
                                                </span>

                                            @endif

                                        </td>

                                        <td class="px-6 py-4 text-slate-500 whitespace-nowrap">
                                            {{ $purchase->created_at->format('d/m/Y') }}
                                        </td>

                                    </tr>

                                @endforeach

                            @else

                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">

                                        <p class="font-semibold text-slate-700">
                                            Belum Ada Riwayat Pembelian
                                        </p>

                                        <p class="text-sm text-slate-400 mt-2">
                                            Transaksi kamu akan muncul di sini.
                                        </p>

                                    </td>
                                </tr>

                            @endif

                        </tbody>

                    </table>

                </div>

            </div>


        </div>

    </div>

</x-app-layout>
