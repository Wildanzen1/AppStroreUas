<x-admin-layout title="Kategori">
    <x-slot name="actions">
        <a href="{{ route('admin.categories.create') }}"
           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg">
            + Tambah Kategori
        </a>
    </x-slot>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm">
        <form method="GET" class="p-4 border-b border-slate-100 flex gap-3">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kategori..."
                   class="flex-1 max-w-sm rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            <button class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-medium">Cari</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="text-left px-6 py-3">Nama</th>
                        <th class="text-left px-6 py-3">Slug</th>
                        <th class="text-left px-6 py-3">Aplikasi</th>
                        <th class="text-left px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($categories as $category)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-900">{{ $category->name }}</p>
                                <p class="text-xs text-slate-500 line-clamp-1">{{ $category->description }}</p>
                            </td>
                            <td class="px-6 py-4 text-slate-500">{{ $category->slug }}</td>
                            <td class="px-6 py-4">{{ $category->applications_count }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                    {{ $category->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="text-indigo-600 font-medium hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                          onsubmit="return confirm('Hapus kategori {{ $category->name }}?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 font-medium hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-12 text-center text-slate-500">Belum ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($categories->hasPages())
            <div class="p-4 border-t border-slate-100">{{ $categories->links() }}</div>
        @endif
    </div>
</x-admin-layout>