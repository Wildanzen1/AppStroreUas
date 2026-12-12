@php
    $isEdit = $application->exists;
    $input = 'mt-2 w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500';
@endphp
<x-admin-layout :title="$isEdit ? 'Edit Aplikasi' : 'Tambah Aplikasi'">
    <form method="POST" enctype="multipart/form-data"
          action="{{ $isEdit ? route('admin.applications.update', $application) : route('admin.applications.store') }}"
          class="grid lg:grid-cols-3 gap-6">
        @csrf
        @if($isEdit) @method('PUT') @endif

        {{-- Kolom kiri --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 space-y-5">
                <h2 class="font-bold text-slate-900">Informasi Utama</h2>

                <div>
                    <label class="block text-sm font-semibold text-slate-700">Nama Aplikasi</label>
                    <input type="text" name="name" value="{{ old('name', $application->name) }}" required class="{{ $input }}">
                    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Kategori</label>
                        <select name="category_id" required class="{{ $input }}">
                            <option value="">Pilih kategori</option>
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}" @selected(old('category_id', $application->category_id) == $c->id)>{{ $c->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Developer</label>
                        <input type="text" name="developer" value="{{ old('developer', $application->developer) }}" class="{{ $input }}">
                        @error('developer') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Versi</label>
                        <input type="text" name="version" value="{{ old('version', $application->version) }}" required class="{{ $input }}">
                        @error('version') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Platform</label>
                        <select name="platform" class="{{ $input }}">
                            @foreach($platforms as $p)
                                <option @selected(old('platform', $application->platform) === $p)>{{ $p }}</option>
                            @endforeach
                        </select>
                        @error('platform') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700">Deskripsi Singkat</label>
                    <input type="text" name="short_description" maxlength="255"
                           value="{{ old('short_description', $application->short_description) }}" class="{{ $input }}">
                    @error('short_description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700">Deskripsi Lengkap</label>
                    <textarea name="description" rows="8" class="{{ $input }}">{{ old('description', $application->description) }}</textarea>
                    @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Kolom kanan --}}
        <div class="space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 space-y-5">
                <h2 class="font-bold text-slate-900">Publikasi</h2>

                <div>
                    <label class="block text-sm font-semibold text-slate-700">Status</label>
                    <select name="status" class="{{ $input }}">
                        <option value="draft" @selected(old('status', $application->status) === 'draft')>Draft</option>
                        <option value="published" @selected(old('status', $application->status) === 'published')>Published</option>
                    </select>
                    @error('status') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

            </div>

            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 space-y-5">
                <h2 class="font-bold text-slate-900">Project links</h2>

                <div>
                    <label class="block text-sm font-semibold text-slate-700">Website URL</label>
                    <input type="url" name="homepage" value="{{ old('homepage', $application->homepage) }}"
                           placeholder="https://example.com" class="{{ $input }}">
                    @error('homepage') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700">Source code URL</label>
                    <input type="url" name="source" value="{{ old('source', $application->source) }}"
                           placeholder="https://github.com/user/repo" class="{{ $input }}">
                    @error('source') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 space-y-5">
                <h2 class="font-bold text-slate-900">Media & File</h2>

                <div x-data="{ preview: '{{ $application->cover_image ? asset('storage/'.$application->cover_image) : '' }}' }">
                    <label class="block text-sm font-semibold text-slate-700">Cover (maks 2 MB)</label>
                    <template x-if="preview">
                        <img :src="preview" class="mt-2 w-full h-40 object-cover rounded-xl border border-slate-200" alt="">
                    </template>
                    <input type="file" name="cover_image" accept="image/*"
                           @change="preview = URL.createObjectURL($event.target.files[0])"
                           class="mt-2 block w-full text-sm text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:font-semibold file:text-indigo-700">
                    @error('cover_image') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700">File Aplikasi</label>
                    @if($application->file_path)
                        <p class="mt-1 text-xs text-emerald-600">✓ File sudah terunggah: {{ basename($application->file_path) }}</p>
                    @endif
                    <input type="file" name="app_file"
                           class="mt-2 block w-full text-sm text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:font-semibold file:text-indigo-700">
                    <p class="mt-1 text-xs text-slate-400">Disimpan privat (tidak bisa diakses publik).</p>
                    @error('app_file') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex gap-3">
                <button class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-3 rounded-lg">Simpan</button>
                <a href="{{ route('admin.applications.index') }}" class="px-6 py-3 rounded-lg border border-slate-300 text-slate-600 font-medium bg-white">Batal</a>
            </div>
        </div>
    </form>
</x-admin-layout>