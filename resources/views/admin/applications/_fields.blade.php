@php $cover = $application->cover_image ? asset('storage/'.$application->cover_image) : null; @endphp
<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Name</label>
        <input id="name" name="name" maxlength="150" required value="{{ old('name', $application->name) }}"
               class="form-control @error('name') is-invalid @enderror">
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="cover_image" class="form-label">Logo file (max 2 MB)</label>
        <input id="cover_image" name="cover_image" type="file" accept="image/*"
               class="form-control @error('cover_image') is-invalid @enderror">
        @error('cover_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @if($cover)
            <img src="{{ $cover }}" alt="Current logo" class="rounded-3 mt-2 object-fit-cover" style="width:52px;height:52px;">
        @endif
    </div>
    <div class="col-md-6">
        <label for="category_id" class="form-label">Category</label>
        <select id="category_id" name="category_id" required class="form-select @error('category_id') is-invalid @enderror">
            <option value="">Choose a category</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id', $application->category_id) == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @if($categories->isEmpty())
            <div class="form-text">No categories yet. <a href="{{ route('admin.categories.create') }}">Add one first</a>.</div>
        @endif
    </div>
    <div class="col-md-6">
        <label for="version" class="form-label">Version</label>
        <input id="version" name="version" maxlength="20" required value="{{ old('version', $application->version) }}"
               class="form-control @error('version') is-invalid @enderror">
        @error('version') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="platform" class="form-label">Platform</label>
        <select id="platform" name="platform" class="form-select @error('platform') is-invalid @enderror">
            @foreach($platforms as $p)
                <option @selected(old('platform', $application->platform) === $p)>{{ $p }}</option>
            @endforeach
        </select>
        @error('platform') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="developer" class="form-label">Developer</label>
        <input id="developer" name="developer" maxlength="100" value="{{ old('developer', $application->developer) }}"
               class="form-control @error('developer') is-invalid @enderror">
        @error('developer') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label for="app_file" class="form-label">App file (download)</label>
        @if($application->file_path)
            <div class="small text-accent mb-2 text-break">
                <i class="bi bi-check-circle-fill me-1"></i>Uploaded: {{ basename($application->file_path) }}
            </div>
        @endif
        <input id="app_file" name="app_file" type="file" class="form-control @error('app_file') is-invalid @enderror">
        @error('app_file') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label for="short_description" class="form-label">Short description</label>
        <input id="short_description" name="short_description" maxlength="255"
               value="{{ old('short_description', $application->short_description) }}"
               class="form-control @error('short_description') is-invalid @enderror">
        @error('short_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label for="description" class="form-label">Description</label>
        <textarea id="description" name="description" rows="3"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $application->description) }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="homepage" class="form-label">Website URL</label>
        <input id="homepage" name="homepage" type="url" value="{{ old('homepage', $application->homepage) }}"
               class="form-control @error('homepage') is-invalid @enderror">
        @error('homepage') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="source" class="form-label">Source URL</label>
        <input id="source" name="source" type="url" value="{{ old('source', $application->source) }}"
               class="form-control @error('source') is-invalid @enderror">
        @error('source') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
            <option value="published" @selected(old('status', $application->status) === 'published')>Published</option>
            <option value="draft" @selected(old('status', $application->status) === 'draft')>Draft</option>
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
