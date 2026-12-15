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
    <div class="col-12">
        <label class="form-label">Platform &amp; download link</label>
        @php($downloads = old('downloads', is_array($application->downloads) ? $application->downloads : []))
        <div class="row g-2">
            @foreach(\App\Http\Controllers\Admin\ApplicationController::PLATFORMS as $p)
                @php($entry = collect($downloads)->firstWhere('platform', $p))
                <div class="col-md-6 mb-2">
                    <div class="form-check">
                        <input class="form-check-input platform-check" type="checkbox" name="platforms[]"
                               value="{{ $p }}" id="plat-{{ Str::slug($p) }}" {{ $entry ? 'checked' : '' }}>
                        <label class="form-check-label" for="plat-{{ Str::slug($p) }}">{{ $p }}</label>
                    </div>
                    <input type="text" name="download_urls[]" class="form-control mt-1 platform-url"
                           placeholder="https://... or downloads/file" value="{{ $entry['url'] ?? '' }}"
                           {{ $entry ? '' : 'disabled' }}>
                </div>
            @endforeach
        </div>
        @error('platforms') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
        <small class="form-text text-muted-custom">Centang platform lalu isi link download di sampingnya.</small>
    </div>
    <div class="col-md-6">
        <label for="developer" class="form-label">Developer</label>
        <input id="developer" name="developer" maxlength="100" value="{{ old('developer', $application->developer) }}"
               class="form-control @error('developer') is-invalid @enderror">
        @error('developer') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
    <div class="col-12">
        <label for="screenshots" class="form-label">Screenshots (max 5)</label>
        @if(is_array($application->screenshots) && count($application->screenshots))
            <div class="d-flex flex-wrap gap-2 mb-2">
                @foreach($application->screenshots as $shot)
                    <img src="{{ asset('storage/'.$shot) }}" alt="Screenshot" class="rounded-3 object-fit-cover" style="width:72px;height:48px;">
                @endforeach
            </div>
        @endif
        <input id="screenshots" name="screenshots[]" type="file" accept="image/*" multiple
               class="form-control @error('screenshots') is-invalid @enderror">
        @error('screenshots') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @error('screenshots.*') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <small class="form-text text-muted-custom">Bisa pilih beberapa gambar sekaligus (maksimal 5).</small>
    </div>

    <div class="col-12">
        <label for="whats_new" class="form-label">What's new</label>
        <textarea id="whats_new" name="whats_new" rows="2" class="form-control">{{ old('whats_new', $application->whats_new) }}</textarea>
    </div>
    <div class="col-12">
        <label for="features" class="form-label">Key features (comma separated)</label>
        <input id="features" name="features" class="form-control"
               value="{{ old('features', is_array($application->features) ? implode(', ', $application->features) : '') }}">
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
</div>

<script>
    document.querySelectorAll('.platform-check').forEach(function (box) {
        box.addEventListener('change', function () {
            const input = box.closest('.col-md-6').querySelector('.platform-url');
            if (!input) return;
            input.disabled = !box.checked;
            if (!box.checked) input.value = '';
        });
    });
</script>
