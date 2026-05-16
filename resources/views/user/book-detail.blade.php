@extends('layouts.app')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('books.index') }}" class="text-decoration-none">Books</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($book->title, 30) }}</li>
        </ol>
    </nav>

    <div class="row g-5">
        <!-- Book Image -->
        <div class="col-lg-4 col-md-5">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden sticky-top" style="top: 100px;">
                @if($book->cover_image)
                    <img src="{{ Storage::url($book->cover_image) }}" class="img-fluid w-100" alt="{{ $book->title }}">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 400px;">
                        <i class="bi bi-book text-muted" style="font-size: 5rem;"></i>
                    </div>
                @endif
            </div>
        </div>

        <!-- Book Details -->
        <div class="col-lg-8 col-md-7">
            <div class="mb-2">
                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2">{{ $book->category->name ?? 'Uncategorized' }}</span>
            </div>
            <h1 class="fw-bold mb-2">{{ $book->title }}</h1>
            <p class="fs-5 text-muted mb-4"><i class="bi bi-pen me-2"></i>{{ $book->author }}</p>
            
            <div class="d-flex align-items-center gap-3 mb-4 p-3 bg-light rounded-4 border">
                <div class="fs-2 fw-bold text-primary">Rp {{ number_format($book->price, 0, ',', '.') }}</div>
                <div class="ms-auto text-end">
                    <span class="badge {{ $book->stock > 0 ? 'bg-success' : 'bg-danger' }} rounded-pill px-3 py-2">
                        {{ $book->stock > 0 ? 'In Stock: '.$book->stock : 'Out of Stock' }}
                    </span>
                </div>
            </div>

            <div class="mb-5">
                <h5 class="fw-bold mb-3">Description</h5>
                <p class="text-muted lh-lg" style="text-align: justify;">{{ $book->description }}</p>
            </div>

            @if($book->stock > 0)
            <form action="{{ route('cart.add', $book->id) }}" method="POST" class="d-flex gap-3 align-items-center bg-white p-4 rounded-4 shadow-sm border">
                @csrf
                <div class="d-flex align-items-center gap-2">
                    <label for="quantity" class="fw-bold text-muted mb-0">QTY:</label>
                    <input type="number" name="quantity" id="quantity" class="form-control text-center rounded-pill" value="1" min="1" max="{{ $book->stock }}" style="width: 80px;">
                </div>
                <button type="submit" class="btn btn-primary btn-lg rounded-pill flex-grow-1">
                    <i class="bi bi-cart-plus me-2"></i> Add to Cart
                </button>
            </form>
            @else
            <div class="alert alert-warning rounded-4 border-0 shadow-sm p-4 d-flex align-items-center gap-3">
                <i class="bi bi-exclamation-circle-fill fs-3"></i>
                <div class="mb-0 fs-5">Sorry, this book is currently out of stock. Please check back later.</div>
            </div>
            @endif
        </div>
    </div>

    <!-- Related Books -->
    @if($relatedBooks->count() > 0)
    <div class="mt-5 pt-5 border-top">
        <h3 class="fw-bold mb-4">You might also like</h3>
        <div class="row g-4">
            @foreach($relatedBooks as $related)
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card h-100 border-0 shadow-sm transition">
                    @if($related->cover_image)
                        <img src="{{ Storage::url($related->cover_image) }}" class="card-img-top book-img" alt="{{ $related->title }}" style="height: 200px;">
                    @else
                        <div class="card-img-top book-img bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="bi bi-book text-muted fs-1"></i>
                        </div>
                    @endif
                    <div class="card-body p-3">
                        <a href="{{ route('books.show', $related->id) }}" class="text-decoration-none text-dark">
                            <h6 class="fw-bold mb-1">{{ Str::limit($related->title, 30) }}</h6>
                        </a>
                        <p class="text-muted small mb-2">{{ $related->author }}</p>
                        <div class="fw-bold text-primary">Rp {{ number_format($related->price, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
