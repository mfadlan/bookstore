@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex align-items-center gap-3 mb-4">
        <i class="bi bi-cart3 fs-2 text-primary"></i>
        <h2 class="fw-bold m-0">Your Cart</h2>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-4" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4" role="alert">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($carts->isEmpty())
    <div class="text-center py-5">
        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 100px; height: 100px;">
            <i class="bi bi-cart-x fs-1 text-muted"></i>
        </div>
        <h4 class="fw-bold">Your cart is empty!</h4>
        <p class="text-muted mb-4">Looks like you haven't added any books to your cart yet.</p>
        <a href="{{ route('books.index') }}" class="btn btn-primary rounded-pill px-4">Start Shopping</a>
    </div>
    @else
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @foreach($carts as $cart)
                        <li class="list-group-item p-4 border-bottom">
                            <div class="row align-items-center">
                                <div class="col-md-2 col-3">
                                    @if($cart->book->cover_image)
                                        <img src="{{ Storage::url($cart->book->cover_image) }}" class="img-fluid rounded-3" alt="{{ $cart->book->title }}">
                                    @else
                                        <div class="bg-light rounded-3 d-flex align-items-center justify-content-center" style="height: 80px;">
                                            <i class="bi bi-book text-muted"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-4 col-9 mb-3 mb-md-0">
                                    <h5 class="fw-bold mb-1">
                                        <a href="{{ route('books.show', $cart->book->id) }}" class="text-decoration-none text-dark">{{ $cart->book->title }}</a>
                                    </h5>
                                    <p class="text-muted small mb-0">{{ $cart->book->author }}</p>
                                    <div class="fw-bold text-primary mt-1 d-md-none">Rp {{ number_format($cart->book->price, 0, ',', '.') }}</div>
                                </div>
                                <div class="col-md-2 col-4 text-center d-none d-md-block fw-bold text-primary">
                                    Rp {{ number_format($cart->book->price, 0, ',', '.') }}
                                </div>
                                <div class="col-md-3 col-6">
                                    <form action="{{ route('cart.update', $cart->id) }}" method="POST" class="d-flex align-items-center">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="quantity" class="form-control form-control-sm text-center rounded-start-pill" value="{{ $cart->quantity }}" min="1" max="{{ $cart->book->stock }}">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary rounded-end-pill px-3" title="Update Quantity">
                                            <i class="bi bi-arrow-clockwise"></i>
                                        </button>
                                    </form>
                                </div>
                                <div class="col-md-1 col-2 text-end">
                                    <form action="{{ route('cart.remove', $cart->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle p-2 d-flex align-items-center justify-content-center" title="Remove Item">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 bg-light sticky-top" style="top: 100px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4 border-bottom pb-3">Order Summary</h5>
                    
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Subtotal ({{ $carts->sum('quantity') }} items)</span>
                        <span class="fw-semibold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Shipping</span>
                        <span class="text-success">Free</span>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold fs-5">Total</span>
                        <span class="fw-bold fs-4 text-primary">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    
                    <a href="{{ route('order.checkout') }}" class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm">
                        Proceed to Checkout <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
