@php $isEdit = $category->exists; @endphp
<x-admin-layout :title="$isEdit ? 'Edit Kategori' : 'Tambah Kategori'">
    <form method="POST"
          action="{{ $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
          class="max-w-2xl bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8 space-y-6">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div>
            <label class="block text-sm font-semibold text-slate-700">Nama Kategori</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                   class="mt-2 w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
            @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700">Deskripsi</label>
            <textarea name="description" rows="3"
                      class="mt-2 w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $category->description) }}</textarea>
            @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <label class="flex items-center gap-3">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active))
                   class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
            <span class="text-sm text-slate-700">Aktifkan kategori (tampil di toko)</span>
        </label>

        <div class="flex gap-3 pt-2">
            <button class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2.5 rounded-lg">Simpan</button>
            <a href="{{ route('admin.categories.index') }}" class="px-6 py-2.5 rounded-lg border border-slate-300 text-slate-600 font-medium">Batal</a>
        </div>
    </form>
</x-admin-layout>