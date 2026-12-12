@php
    $isEdit = $application->exists;
    $cover = $application->cover_image ? asset('storage/'.$application->cover_image) : '';
@endphp
<x-admin-layout :title="$isEdit ? 'Edit App' : 'Add App'">
    <div class="mb-4">
        <h1 class="section-title fs-2 mb-1">{{ $isEdit ? 'Edit app' : 'Add app' }}</h1>
        <p class="text-muted-custom small mb-0">
            {{ $isEdit ? 'Update the details of '.$application->name.'.' : 'Fill in the details of the new app.' }}
        </p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger border-0">Please fix the highlighted fields. Selected files need to be chosen again.</div>
    @endif

    <form method="POST" enctype="multipart/form-data" class="os-form row g-4"
          action="{{ $isEdit ? route('admin.applications.update', $application) : route('admin.applications.store') }}">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="col-lg-8">
            <div class="card os-card os-panel p-4">
                <h2 class="section-title fs-5 mb-3">Main information</h2>

                <div class="row g-3">
                    <div class="col-12">
                        <label for="name" class="form-label">App name</label>
                        <input type="text" id="name" name="name" maxlength="150" required
                               value="{{ old('name', $application->name) }}"
                               class="form-control @error('name') is-invalid @enderror">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-sm-6">
                        <label for="category_id" class="form-label">Category</label>
                        <select id="category_id" name="category_id" required
                                class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">Choose a category</option>
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}" @selected(old('category_id', $application->category_id) == $c->id)>{{ $c->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        @if($categories->isEmpty())
                            <div class="form-text">
                                No categories yet. <a href="{{ route('admin.categories.create') }}">Add one first</a>.
                            </div>
                        @endif
                    </div>

                    <div class="col-sm-6">
                        <label for="developer" class="form-label">Developer</label>
                        <input type="text" id="developer" name="developer" maxlength="100"
                               value="{{ old('developer', $application->developer) }}"
                               class="form-control @error('developer') is-invalid @enderror">
                        @error('developer') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-sm-6">
                        <label for="version" class="form-label">Version</label>
                        <input type="text" id="version" name="version" maxlength="20" required
                               value="{{ old('version', $application->version) }}"
                               class="form-control @error('version') is-invalid @enderror">
                        @error('version') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-sm-6">
                        <label for="platform" class="form-label">Platform</label>
                        <select id="platform" name="platform" class="form-select @error('platform') is-invalid @enderror">
                            @foreach($platforms as $p)
                                <option @selected(old('platform', $application->platform) === $p)>{{ $p }}</option>
                            @endforeach
                        </select>
                        @error('platform') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label for="short_description" class="form-label">Short description</label>
                        <input type="text" id="short_description" name="short_description" maxlength="255"
                               value="{{ old('short_description', $application->short_description) }}"
                               class="form-control @error('short_description') is-invalid @enderror">
                        @error('short_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label">Full description</label>
                        <textarea id="description" name="description" rows="8"
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $application->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card os-card os-panel p-4 mb-4">
                <h2 class="section-title fs-5 mb-3">Publishing</h2>
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="draft" @selected(old('status', $application->status) === 'draft')>Draft</option>
                    <option value="published" @selected(old('status', $application->status) === 'published')>Published</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="form-text">Only published apps appear in the store.</div>
            </div>

            <div class="card os-card os-panel p-4 mb-4">
                <h2 class="section-title fs-5 mb-3">Project links</h2>

                <label for="homepage" class="form-label">Website URL</label>
                <input type="url" id="homepage" name="homepage" placeholder="https://example.com"
                       value="{{ old('homepage', $application->homepage) }}"
                       class="form-control @error('homepage') is-invalid @enderror">
                @error('homepage') <div class="invalid-feedback">{{ $message }}</div> @enderror

                <label for="source" class="form-label mt-3">Source code URL</label>
                <input type="url" id="source" name="source" placeholder="https://github.com/user/repo"
                       value="{{ old('source', $application->source) }}"
                       class="form-control @error('source') is-invalid @enderror">
                @error('source') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="card os-card os-panel p-4">
                <h2 class="section-title fs-5 mb-3">Media &amp; file</h2>

                <label for="cover_image" class="form-label">Cover image (max 2 MB)</label>
                <img id="coverPreview" alt="Cover preview" @if($cover) src="{{ $cover }}" @endif
                     class="w-100 rounded-3 object-fit-cover mb-2 {{ $cover ? '' : 'd-none' }}" style="height:160px;">
                <input type="file" id="cover_image" name="cover_image" accept="image/*"
                       class="form-control @error('cover_image') is-invalid @enderror">
                @error('cover_image') <div class="invalid-feedback">{{ $message }}</div> @enderror

                <label for="app_file" class="form-label mt-3">App file</label>
                @if($application->file_path)
                    <div class="small text-accent mb-2 text-break">
                        <i class="bi bi-check-circle-fill me-1"></i>Uploaded: {{ basename($application->file_path) }}
                    </div>
                @endif
                <input type="file" id="app_file" name="app_file"
                       class="form-control @error('app_file') is-invalid @enderror">
                @error('app_file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="form-text">Stored privately, downloadable only by signed-in users.</div>
            </div>
        </div>

        <div class="col-12 d-flex justify-content-end gap-2">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-accent rounded-pill px-4">Cancel</a>
            <button type="submit" class="btn btn-accent rounded-pill px-4">
                <i class="bi bi-check-lg me-1"></i>{{ $isEdit ? 'Save changes' : 'Add app' }}
            </button>
        </div>
    </form>

    <script>
        document.getElementById('cover_image').addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;

            const preview = document.getElementById('coverPreview');
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        });
    </script>
</x-admin-layout>
