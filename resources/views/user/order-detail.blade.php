@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <a href="{{ route('order.my') }}" class="text-decoration-none text-muted mb-2 d-inline-block"><i class="bi bi-arrow-left me-1"></i> Back to Orders</a>
        <h2 class="fw-bold m-0">Order Details</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4" role="alert">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        <!-- Main Details -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4 p-md-5">
                    <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom pb-4 mb-4">
                        <div>
                            <p class="text-muted mb-1">Order Number</p>
                            <h4 class="fw-bold mb-0 text-primary">{{ $order->order_number }}</h4>
                        </div>
                        <div class="text-md-end mt-3 mt-md-0">
                            <p class="text-muted mb-1">Order Date</p>
                            <p class="fw-semibold mb-0">{{ $order->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>

                    <div class="row mb-5">
                        <div class="col-md-6 mb-4 mb-md-0">
                            <h6 class="fw-bold text-muted mb-3 text-uppercase" style="letter-spacing: 1px;">Shipping Address</h6>
                            <p class="mb-0 lh-lg">{{ $order->shipping_address }}</p>
                            @if($order->notes)
                            <div class="mt-3 p-3 bg-light rounded-3 border-start border-4 border-warning">
                                <small class="fw-bold text-muted d-block mb-1">Notes:</small>
                                <small>{{ $order->notes }}</small>
                            </div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold text-muted mb-3 text-uppercase" style="letter-spacing: 1px;">Payment Method</h6>
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <i class="bi bi-cash-coin fs-4 text-success"></i>
                                <span class="fw-semibold">Payment at Delivery (COD)</span>
                            </div>
                            <h6 class="fw-bold text-muted mb-2 mt-4 text-uppercase" style="letter-spacing: 1px;">Status</h6>
                            @php
                                $statusClass = match($order->status) {
                                    'pending' => 'bg-warning text-dark',
                                    'processing' => 'bg-info text-dark',
                                    'shipped' => 'bg-primary',
                                    'delivered' => 'bg-success',
                                    'cancelled' => 'bg-danger',
                                    default => 'bg-secondary'
                                };
                            @endphp
                            <span class="badge {{ $statusClass }} rounded-pill px-3 py-2 fs-6">{{ ucfirst($order->status) }}</span>
                        </div>
                    </div>

                    <h5 class="fw-bold mb-4 border-bottom pb-3">Items Ordered</h5>
                    <div class="table-responsive">
                        <table class="table align-middle border-bottom mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 rounded-start">Item</th>
                                    <th class="border-0 text-center">Price</th>
                                    <th class="border-0 text-center">Qty</th>
                                    <th class="border-0 text-end rounded-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                <tr>
                                    <td class="py-3 border-light">
                                        <div class="d-flex align-items-center gap-3">
                                            @if($item->book->cover_image)
                                                <img src="{{ Storage::url($item->book->cover_image) }}" class="rounded" width="40" height="40" style="object-fit: cover;" alt="">
                                            @else
                                                <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted" style="width: 40px; height: 40px;">
                                                    <i class="bi bi-book"></i>
                                                </div>
                                            @endif
                                            <a href="{{ route('books.show', $item->book_id) }}" class="text-decoration-none text-dark fw-semibold">
                                                {{ $item->book->title }}
                                            </a>
                                        </div>
                                    </td>
                                    <td class="text-center py-3 border-light text-muted">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="text-center py-3 border-light fw-bold">{{ $item->quantity }}</td>
                                    <td class="text-end py-3 border-light fw-semibold">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Summary -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 bg-light">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4 border-bottom pb-3">Order Total</h5>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Shipping</span>
                        <span class="text-success">Free</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4 border-top pt-3">
                        <span class="fw-bold fs-5">Total</span>
                        <span class="fw-bold fs-4 text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                    
                    @if($order->status == 'pending')
                    <div class="alert alert-warning border-0 rounded-3 mb-0 d-flex align-items-start gap-2">
                        <i class="bi bi-info-circle-fill mt-1"></i>
                        <small>Your order is currently pending. Prepare exact cash for when the books arrive.</small>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
