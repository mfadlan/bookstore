@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="mb-5">
        <h2 class="fw-bold m-0"><i class="bi bi-wallet2 text-primary me-2"></i>Checkout</h2>
        <p class="text-muted mt-2">Please review your items and enter shipping details to complete the order.</p>
    </div>

    <form action="{{ route('order.place') }}" method="POST">
        @csrf
        <div class="row g-4">
            <!-- Checkout Form -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4 p-md-5">
                        <h4 class="fw-bold mb-4 border-bottom pb-3">Shipping Address</h4>
                        
                        <div class="mb-4">
                            <label for="shipping_address" class="form-label fw-bold">Full Address <span class="text-danger">*</span></label>
                            <textarea class="form-control bg-light @error('shipping_address') is-invalid @enderror" id="shipping_address" name="shipping_address" rows="4" placeholder="Enter your full street address, apartment number, city, and postal code..." required>{{ old('shipping_address', Auth::user()->address) }}</textarea>
                            @error('shipping_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="notes" class="form-label fw-bold">Order Notes (Optional)</label>
                            <textarea class="form-control bg-light" id="notes" name="notes" rows="2" placeholder="Any special instructions for delivery?">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>
                
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <h4 class="fw-bold mb-4 border-bottom pb-3">Payment Method</h4>
                        
                        <div class="p-3 border rounded-3 bg-light d-flex align-items-center gap-3">
                            <i class="bi bi-cash-coin fs-2 text-success"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Payment at Delivery (COD)</h6>
                                <p class="text-muted small mb-0">Pay with cash when your books arrive at your doorstep.</p>
                            </div>
                            <div class="ms-auto">
                                <i class="bi bi-check-circle-fill text-primary fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 bg-light sticky-top" style="top: 100px;">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4 border-bottom pb-3">Order Summary</h4>
                        
                        <div class="mb-4" style="max-height: 300px; overflow-y: auto;">
                            @foreach($carts as $cart)
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="bg-white rounded-3 d-flex align-items-center justify-content-center border" style="width: 60px; height: 60px; flex-shrink: 0;">
                                    @if($cart->book->cover_image)
                                        <img src="{{ Storage::url($cart->book->cover_image) }}" class="img-fluid rounded-3 h-100 object-fit-cover" alt="{{ $cart->book->title }}">
                                    @else
                                        <i class="bi bi-book text-muted fs-4"></i>
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold mb-0 text-truncate" style="max-width: 150px;">{{ $cart->book->title }}</h6>
                                    <small class="text-muted">Qty: {{ $cart->quantity }}</small>
                                </div>
                                <div class="fw-bold text-end">
                                    Rp {{ number_format($cart->book->price * $cart->quantity, 0, ',', '.') }}
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        <div class="border-top pt-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Subtotal</span>
                                <span class="fw-semibold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Shipping</span>
                                <span class="text-success">Free</span>
                            </div>
                            <div class="d-flex justify-content-between mb-4 border-top pt-3">
                                <span class="fw-bold fs-5">Total To Pay</span>
                                <span class="fw-bold fs-4 text-primary">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm">
                            Place Order Now <i class="bi bi-check2-circle ms-2"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
