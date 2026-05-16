@extends('layouts.admin')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.orders.index') }}" class="text-decoration-none text-muted mb-2 d-inline-block"><i class="bi bi-arrow-left me-1"></i> Back to Orders</a>
    <h2 class="fw-bold m-0">Order Details: {{ $order->order_number }}</h2>
</div>

<div class="row g-4">
    <!-- Main Details -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4 p-md-5">
                <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom pb-4 mb-4">
                    <div>
                        <p class="text-muted mb-1">Customer</p>
                        <h5 class="fw-bold mb-0 text-primary d-flex align-items-center gap-2">
                            <i class="bi bi-person-circle fs-4"></i> {{ $order->user->name ?? 'Guest' }}
                        </h5>
                        <p class="text-muted small mt-1 mb-0">{{ $order->user->email ?? '' }}</p>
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
                                            <img src="{{ Storage::url($item->book->cover_image) }}" class="rounded shadow-sm" width="40" height="60" style="object-fit: cover;" alt="">
                                        @else
                                            <div class="bg-light rounded shadow-sm d-flex align-items-center justify-content-center text-muted" style="width: 40px; height: 60px;">
                                                <i class="bi bi-book"></i>
                                            </div>
                                        @endif
                                        <a href="{{ route('admin.books.edit', $item->book_id) }}" class="text-decoration-none text-dark fw-semibold">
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
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4 border-bottom pb-3">Order Status</h5>
                
                <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <select name="status" class="form-select bg-light rounded-pill border-0 shadow-sm py-2">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Payment Status</label>
                        <select name="payment_status" class="form-select bg-light rounded-pill border-0 shadow-sm py-2">
                            <option value="unpaid" {{ $order->payment_status == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                            <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill">Update Status</button>
                </form>
            </div>
        </div>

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
                <div class="d-flex justify-content-between mb-0 border-top pt-3">
                    <span class="fw-bold fs-5">Total</span>
                    <span class="fw-bold fs-4 text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
