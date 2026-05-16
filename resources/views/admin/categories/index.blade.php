@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0">Categories</h2>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary rounded-pill shadow-sm px-4">
        <i class="bi bi-plus-lg me-2"></i> Add Category
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted">
                    <tr>
                        <th class="px-4 py-3 border-0">Name</th>
                        <th class="py-3 border-0">Slug</th>
                        <th class="py-3 border-0">Description</th>
                        <th class="py-3 border-0 text-center">Total Books</th>
                        <th class="px-4 py-3 border-0 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                    <tr>
                        <td class="px-4 py-3 fw-bold">{{ $category->name }}</td>
                        <td class="py-3 text-muted">{{ $category->slug }}</td>
                        <td class="py-3">{{ Str::limit($category->description, 50) }}</td>
                        <td class="py-3 text-center">
                            <span class="badge badge-soft-primary rounded-pill px-3 fs-6">{{ $category->books_count }}</span>
                        </td>
                        <td class="px-4 py-3 text-end">
                            <div class="btn-group">
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-tags fs-1 d-block mb-3"></i>
                            <p>No categories found.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $categories->links() }}
</div>
@endsection
