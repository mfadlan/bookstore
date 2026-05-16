@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Search and Filter Header -->
    <div class="bg-white p-4 rounded-4 shadow-sm mb-4 border">
        <form action="{{ route('books.index') }}" method="GET" class="row g-3 align-items-center">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search by title or author..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select form-control">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100 rounded-pill">Filter</button>
            </div>
        </form>
    </div>

    <div class="row g-4">
        @forelse($books as $book)
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card h-100 border-0 shadow-sm transition">
                @if($book->cover_image)
                    <img src="{{ Storage::url($book->cover_image) }}" class="card-img-top book-img" alt="{{ $book->title }}">
                @else
                    <div class="card-img-top book-img bg-light d-flex align-items-center justify-content-center">
                        <i class="bi bi-book text-muted fs-1"></i>
                    </div>
                @endif
                
                <div class="card-body d-flex flex-column">
                    <div class="mb-2">
                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill">{{ $book->category->name ?? 'Uncategorized' }}</span>
                    </div>
                    <a href="{{ route('books.show', $book->id) }}" class="text-decoration-none text-dark">
                        <h5 class="book-title">{{ Str::limit($book->title, 40) }}</h5>
                    </a>
                    <p class="book-author"><i class="bi bi-pen"></i> {{ $book->author }}</p>
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <span class="book-price">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                        <a href="{{ route('books.show', $book->id) }}" class="btn btn-sm btn-outline-primary rounded-circle" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5 text-muted">
            <i class="bi bi-journal-x fs-1 d-block mb-3"></i>
            <h4>No books found!</h4>
            <p>Try adjusting your search or filter criteria.</p>
            <a href="{{ route('books.index') }}" class="btn btn-outline-primary mt-3 rounded-pill px-4">Clear Filters</a>
        </div>
        @endforelse
    </div>
    
    <div class="d-flex justify-content-center mt-5">
        {{ $books->links() }}
    </div>
</div>
@endsection
