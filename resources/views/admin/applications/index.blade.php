<x-admin-layout title="Aplikasi">
    <x-slot name="actions">
        <a href="{{ route('admin.applications.create') }}"
           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg">
            + Tambah Aplikasi
        </a>
    </x-slot>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm">
        <form method="GET" class="p-4 border-b border-slate-100 flex flex-wrap gap-3">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari aplikasi..."
                   class="flex-1 min-w-48 max-w-sm rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            <select name="status" class="rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Semua status</option>
                <option value="published" @selected(request('status') === 'published')>Published</option>
                <option value="draft" @selected(request('status') === 'draft')>Draft</option>
            </select>
            <button class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-medium">Filter</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="text-left px-6 py-3">Aplikasi</th>
                        <th class="text-left px-6 py-3">Kategori</th>
                        <th class="text-left px-6 py-3">Harga</th>
                        <th class="text-left px-6 py-3">Status</th>
                        <th class="text-left px-6 py-3">Unduhan</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($applications as $app)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($app->cover_image)
                                        <img src="{{ asset('storage/'.$app->cover_image) }}" class="w-11 h-11 rounded-xl object-cover" alt="">
                                    @else
                                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-500 text-white flex items-center justify-center font-bold">
                                            {{ strtoupper(substr($app->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $app->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $app->developer ?? '-' }} · v{{ $app->version }} · {{ $app->platform }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $app->category->name ?? '-' }}</td>
                            <td class="px-6 py-4 font-medium">
                                {{ $app->is_free ? 'Gratis' : 'Rp '.number_format($app->price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                    {{ $app->status === 'published' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ ucfirst($app->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ number_format($app->downloads_count) }}</td>
                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-3">
                                    @if($app->status === 'published')
                                        <a href="{{ route('applications.show', $app->slug) }}" target="_blank" class="text-slate-500 hover:underline">Lihat</a>
                                    @endif
                                    <a href="{{ route('admin.applications.edit', $app) }}" class="text-indigo-600 font-medium hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('admin.applications.destroy', $app) }}"
                                          onsubmit="return confirm('Hapus aplikasi {{ $app->name }}?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 font-medium hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-12 text-center text-slate-500">Belum ada aplikasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($applications->hasPages())
            <div class="p-4 border-t border-slate-100">{{ $applications->links() }}</div>
        @endif
    </div>
</x-admin-layout>