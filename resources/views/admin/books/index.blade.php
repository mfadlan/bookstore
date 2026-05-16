@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0">Books</h2>
    <a href="{{ route('admin.books.create') }}" class="btn btn-primary rounded-pill shadow-sm px-4">
        <i class="bi bi-plus-lg me-2"></i> Add Book
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted">
                    <tr>
                        <th class="px-4 py-3 border-0">Cover</th>
                        <th class="py-3 border-0">Title</th>
                        <th class="py-3 border-0">Author</th>
                        <th class="py-3 border-0">Category</th>
                        <th class="py-3 border-0">Price</th>
                        <th class="py-3 border-0">Stock</th>
                        <th class="px-4 py-3 border-0 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $book)
                    <tr>
                        <td class="px-4 py-3">
                            @if($book->cover_image)
                                <img src="{{ Storage::url($book->cover_image) }}" class="rounded shadow-sm" width="50" height="70" style="object-fit: cover;" alt="{{ $book->title }}">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted shadow-sm" style="width: 50px; height: 70px;">
                                    <i class="bi bi-book"></i>
                                </div>
                            @endif
                        </td>
                        <td class="py-3 fw-bold">{{ Str::limit($book->title, 30) }}</td>
                        <td class="py-3 text-muted">{{ $book->author }}</td>
                        <td class="py-3">
                            <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3">{{ $book->category->name ?? '-' }}</span>
                        </td>
                        <td class="py-3 fw-semibold text-primary">Rp {{ number_format($book->price, 0, ',', '.') }}</td>
                        <td class="py-3">
                            <span class="badge {{ $book->stock > 10 ? 'bg-success' : ($book->stock > 0 ? 'bg-warning' : 'bg-danger') }} rounded-pill px-3">
                                {{ $book->stock }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-end">
                            <div class="btn-group">
                                <a href="{{ route('admin.books.edit', $book->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this book?');">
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
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-journal-x fs-1 d-block mb-3"></i>
                            <p>No books found.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $books->links() }}
</div>
@endsection
