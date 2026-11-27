
<x-admin-layout title="Dashboard">

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Admin Dashboard
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Selamat datang kembali, Administrator.
                </p>
            </div>

            <span class="px-4 py-2 bg-indigo-100 text-indigo-700 rounded-lg text-sm font-semibold">
                Administrator
            </span>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Statistik --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center">
                        <p class="text-gray-500 text-sm">Total Pengguna</p>
                        <span class="text-indigo-600 text-xl">♙</span>
                    </div>
                    <h3 class="text-3xl font-bold mt-3">
                        {{ number_format($totalUsers) }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">Pengguna terdaftar</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center">
                        <p class="text-gray-500 text-sm">Total Aplikasi</p>
                        <span class="text-blue-600 text-xl">▣</span>
                    </div>
                    <h3 class="text-3xl font-bold mt-3">
                        {{ number_format($totalApplications) }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        {{ $publishedApplications }} aplikasi dipublikasikan
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center">
                        <p class="text-gray-500 text-sm">Total Transaksi</p>
                        <span class="text-orange-500 text-xl">▤</span>
                    </div>
                    <h3 class="text-3xl font-bold mt-3">
                        {{ number_format($totalTransactions) }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        {{ $pendingTransactions }} menunggu pembayaran
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center">
                        <p class="text-gray-500 text-sm">Pendapatan</p>
                        <span class="text-green-600 text-xl">Rp</span>
                    </div>
                    <h3 class="text-2xl font-bold mt-3">
                        Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        Dari transaksi berhasil
                    </p>
                </div>

            </div>

            {{-- Informasi --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mt-7">

                <div class="lg:col-span-2 bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                    <h3 class="font-bold text-lg text-gray-800">
                        Aktivitas Transaksi Terbaru
                    </h3>

                    <p class="text-sm text-gray-500 mt-1 mb-6">
                        Daftar transaksi terbaru dari pelanggan.
                    </p>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">

                            <thead>
                                <tr class="border-b text-gray-500">
                                    <th class="py-3 pr-4">Pelanggan</th>
                                    <th class="py-3 pr-4">Aplikasi</th>
                                    <th class="py-3 pr-4">Harga</th>
                                    <th class="py-3">Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($recentPurchases as $purchase)
                                    <tr class="border-b last:border-0">
                                        <td class="py-4 pr-4 font-medium">
                                            {{ $purchase->user->name ?? 'Pengguna' }}
                                        </td>

                                        <td class="py-4 pr-4">
                                            {{ $purchase->application->name ?? 'Aplikasi dihapus' }}
                                        </td>

                                        <td class="py-4 pr-4 whitespace-nowrap">
                                            Rp {{ number_format($purchase->gross_amount, 0, ',', '.') }}
                                        </td>

                                        <td class="py-4">
                                            @php
                                                $statusColors = [
                                                    'paid' => 'bg-green-100 text-green-700',
                                                    'pending' => 'bg-yellow-100 text-yellow-700',
                                                    'failed' => 'bg-red-100 text-red-700',
                                                    'expired' => 'bg-gray-100 text-gray-600',
                                                    'refunded' => 'bg-purple-100 text-purple-700',
                                                ];
                                            @endphp

                                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$purchase->status] ?? 'bg-gray-100 text-gray-600' }}">
                                                {{ ucfirst($purchase->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-8 text-center text-gray-400">
                                            Belum ada transaksi.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>
                </div>

                {{-- Ringkasan --}}
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                    <h3 class="font-bold text-lg text-gray-800">
                        Ringkasan Website
                    </h3>

                    <div class="mt-6 space-y-5">

                        <div>
                            <p class="text-sm text-gray-500">
                                Total Kategori
                            </p>
                            <h3 class="text-2xl font-bold mt-1">
                                {{ $totalCategories }}
                            </h3>
                        </div>

                        <div class="border-t pt-5">
                            <p class="text-sm text-gray-500">
                                Aplikasi Dipublikasikan
                            </p>
                            <h3 class="text-2xl font-bold mt-1 text-green-600">
                                {{ $publishedApplications }}
                            </h3>
                        </div>

                        <div class="border-t pt-5">
                            <p class="text-sm text-gray-500">
                                Transaksi Menunggu
                            </p>
                            <h3 class="text-2xl font-bold mt-1 text-orange-500">
                                {{ $pendingTransactions }}
                            </h3>
                        </div>

                        <div class="border-t pt-5">
                            <a href="{{ route('applications.index') }}"
                               class="block text-center bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg py-3 font-semibold transition">
                                Lihat Marketplace
                            </a>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>

</x-admin-layout>