@php $isEdit = $category->exists; @endphp
<x-admin-layout :title="$isEdit ? 'Edit Category' : 'Add Category'">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="section-title fs-2 mb-4">{{ $isEdit ? 'Edit category' : 'Add category' }}</h1>

            <form method="POST" class="card os-card os-panel os-form p-4"
                  action="{{ $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
                @csrf
                @if($isEdit) @method('PUT') @endif

                <label for="name" class="form-label">Category name</label>
                <input type="text" id="name" name="name" maxlength="100" required
                       value="{{ old('name', $category->name) }}"
                       class="form-control @error('name') is-invalid @enderror">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror

                <label for="description" class="form-label mt-3">Description</label>
                <textarea id="description" name="description" rows="3" maxlength="500"
                          class="form-control @error('description') is-invalid @enderror">{{ old('description', $category->description) }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror

                <div class="form-check mt-3">
                    <input type="checkbox" id="is_active" name="is_active" value="1" class="form-check-input"
                           @checked(old('is_active', $category->is_active))>
                    <label for="is_active" class="form-check-label">Active (shown in the store)</label>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-accent rounded-pill px-4">Cancel</a>
                    <button type="submit" class="btn btn-accent rounded-pill px-4">
                        <i class="bi bi-check-lg me-1"></i>{{ $isEdit ? 'Save changes' : 'Add category' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
