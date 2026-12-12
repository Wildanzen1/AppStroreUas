<x-admin-layout title="Categories">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h1 class="section-title fs-2 mb-1">Categories</h1>
            <p class="text-muted-custom small mb-0">Group the apps shown in your store.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-accent rounded-pill px-4">
            <i class="bi bi-plus-lg me-1"></i>Add category
        </a>
    </div>

    <div class="card os-card os-panel p-3 p-md-4">
        <form method="GET" class="os-form row g-2 mb-3">
            <div class="col">
                <input type="search" name="q" value="{{ request('q') }}" class="form-control"
                       placeholder="Search categories..." aria-label="Search categories">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-outline-accent">Search</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table os-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Name</th><th>Slug</th><th>Apps</th><th>Status</th><th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>
                                <div class="fw-bold small">{{ $category->name }}</div>
                                <div class="text-muted-custom" style="font-size:.75rem">{{ \Illuminate\Support\Str::limit($category->description, 80) }}</div>
                            </td>
                            <td class="text-muted-custom small">{{ $category->slug }}</td>
                            <td class="text-muted-custom small">{{ $category->applications_count }}</td>
                            <td>
                                <span class="badge rounded-pill {{ $category->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $category->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-accent"
                                       title="Edit" aria-label="Edit {{ $category->name }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                            data-bs-toggle="modal" data-bs-target="#deleteModal"
                                            data-delete-name="{{ $category->name }}"
                                            data-delete-url="{{ route('admin.categories.destroy', $category) }}"
                                            title="Delete" aria-label="Delete {{ $category->name }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted-custom small py-5">No categories found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($categories->hasPages())
            <div class="mt-3">{{ $categories->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
</x-admin-layout>
