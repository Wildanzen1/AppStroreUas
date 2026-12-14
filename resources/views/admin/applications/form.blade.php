@php $isEdit = $application->exists; @endphp
<x-admin-layout :title="$isEdit ? 'Edit App' : 'Add App'">
    <div class="mb-4">
        <h1 class="section-title fs-2 mb-1">{{ $isEdit ? 'Edit app' : 'Add app' }}</h1>
        <p class="text-muted-custom small mb-0">
            {{ $isEdit ? 'Update the details of '.$application->name.'.' : 'Fill in the details of the new app.' }}
        </p>
    </div>

    <div class="card os-card p-4">
        <form method="POST" enctype="multipart/form-data" class="os-form"
              action="{{ $isEdit ? route('admin.applications.update', $application) : route('admin.applications.store') }}">
            @csrf
            @if($isEdit) @method('PUT') @endif

            @include('admin.applications._fields')

            <button type="submit" class="btn btn-accent rounded-pill px-4 mt-3">{{ $isEdit ? 'Save changes' : 'Add application' }}</button>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-accent rounded-pill px-4 mt-3">Cancel</a>
        </form>
    </div>
</x-admin-layout>
