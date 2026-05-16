@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <h2 class="fw-bold m-0"><i class="bi bi-bag-check text-primary me-2"></i>My Orders</h2>
        <a href="{{ route('books.index') }}" class="btn btn-outline-primary rounded-pill">Continue Shopping</a>
    </div>

    @if($orders->isEmpty())
    <div class="text-center py-5">
        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 100px; height: 100px;">
            <i class="bi bi-receipt text-muted fs-1"></i>
        </div>
        <h4 class="fw-bold">No orders yet</h4>
        <p class="text-muted">You haven't placed any orders. Start exploring our books!</p>
    </div>
    @else
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted">
                    <tr>
                        <th class="px-4 py-3 border-0">Order ID</th>
                        <th class="py-3 border-0">Date</th>
                        <th class="py-3 border-0">Total Amount</th>
                        <th class="py-3 border-0">Payment Method</th>
                        <th class="py-3 border-0">Status</th>
                        <th class="px-4 py-3 border-0 text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td class="px-4 py-3 fw-bold text-dark">{{ $order->order_number }}</td>
                        <td class="py-3 text-muted">{{ $order->created_at->format('d M Y, H:i') }}</td>
                        <td class="py-3 fw-semibold text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td class="py-3">
                            @if($order->payment_method == 'payment_at_delivery')
                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill"><i class="bi bi-cash me-1"></i> COD</span>
                            @else
                                {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}
                            @endif
                        </td>
                        <td class="py-3">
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
                            <span class="badge {{ $statusClass }} rounded-pill px-3">{{ ucfirst($order->status) }}</span>
                        </td>
                        <td class="px-4 py-3 text-end">
                            <a href="{{ route('order.show', $order->id) }}" class="btn btn-sm btn-light border rounded-pill px-3">
                                View Details
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4 d-flex justify-content-center">
        {{ $orders->links() }}
    </div>
    @endif
</div>
@endsection
