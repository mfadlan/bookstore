@extends('layouts.admin')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold m-0">Orders Management</h2>
    <p class="text-muted">Manage customer orders and update their statuses.</p>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted">
                    <tr>
                        <th class="px-4 py-3 border-0">Order ID</th>
                        <th class="py-3 border-0">Customer</th>
                        <th class="py-3 border-0">Date</th>
                        <th class="py-3 border-0">Total</th>
                        <th class="py-3 border-0">Payment Method</th>
                        <th class="py-3 border-0">Status</th>
                        <th class="px-4 py-3 border-0 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td class="px-4 py-3 fw-bold">{{ $order->order_number }}</td>
                        <td class="py-3 fw-semibold">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-person-circle text-primary fs-5"></i>
                                {{ $order->user->name ?? 'Guest' }}
                            </div>
                        </td>
                        <td class="py-3 text-muted">{{ $order->created_at->format('d M Y, H:i') }}</td>
                        <td class="py-3 fw-bold text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td class="py-3">
                            @if($order->payment_method == 'payment_at_delivery')
                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill"><i class="bi bi-cash me-1"></i> COD</span>
                            @else
                                {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}
                            @endif
                        </td>
                        <td class="py-3">
                            <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="payment_status" value="{{ $order->payment_status ?? 'unpaid' }}">
                                <select name="status" class="form-select form-select-sm rounded-pill d-inline w-auto bg-light border-0" onchange="this.form.submit()">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </form>
                        </td>
                        <td class="px-4 py-3 text-end">
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                View Details
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-cart-x fs-1 d-block mb-3"></i>
                            <p>No orders found.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $orders->links() }}
</div>
@endsection
