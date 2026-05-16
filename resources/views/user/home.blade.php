@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="container">
    <div class="hero-section text-center p-5 rounded-4 shadow-sm mb-5">
        <h1 class="hero-title mb-3">Discover Your Next <span class="text-primary">Great Read</span></h1>
        <p class="hero-subtitle mb-4">Explore thousands of books from various genres, from fiction to science.</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('books.index') }}" class="btn btn-primary btn-lg rounded-pill px-5">Browse Books</a>
            @guest
                <a href="{{ route('register') }}" class="btn btn-outline-dark btn-lg rounded-pill px-5">Join Now</a>
            @endguest
        </div>
    </div>
</div>

<!-- Categories -->
<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0">Popular Categories</h3>
        <a href="{{ route('books.index') }}" class="text-primary text-decoration-none fw-semibold">View All <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
        @foreach($categories as $category)
        <div class="col-md-3 col-sm-6">
            <a href="{{ route('books.index', ['category' => $category->id]) }}" class="text-decoration-none">
                <div class="card h-100 text-center py-4 border-0 bg-light hover-shadow transition">
                    <div class="card-body">
                        <div class="fs-1 text-primary mb-3"><i class="bi bi-tags"></i></div>
                        <h5 class="card-title fw-bold text-dark">{{ $category->name }}</h5>
                        <p class="text-muted small mb-0">{{ $category->books_count }} Books</p>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</div>

<!-- Featured Books -->
<div class="container mb-5 pb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0">Featured Books</h3>
    </div>
    <div class="row g-4">
        @forelse($featuredBooks as $book)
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
            <p>No featured books available at the moment.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection