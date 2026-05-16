@extends('layouts.admin')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold">Dashboard</h2>
    <p class="text-muted">Welcome back, {{ Auth::user()->name }}! Here's what's happening with your store today.</p>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm rounded-4 h-100 bg-primary text-white transition hover-shadow">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="mb-2 text-white-50 text-uppercase fw-bold" style="letter-spacing: 1px;">Total Revenue</h6>
                    <h3 class="fw-bold mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                </div>
                <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="bi bi-currency-dollar fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm rounded-4 h-100 transition hover-shadow">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="mb-2 text-muted text-uppercase fw-bold" style="letter-spacing: 1px;">Orders</h6>
                    <h3 class="fw-bold mb-0 text-dark">{{ $totalOrders }}</h3>
                </div>
                <div class="badge-soft-success rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="bi bi-cart fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm rounded-4 h-100 transition hover-shadow">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="mb-2 text-muted text-uppercase fw-bold" style="letter-spacing: 1px;">Total Books</h6>
                    <h3 class="fw-bold mb-0 text-dark">{{ $totalBooks }}</h3>
                </div>
                <div class="badge-soft-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="bi bi-book fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm rounded-4 h-100 transition hover-shadow">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="mb-2 text-muted text-uppercase fw-bold" style="letter-spacing: 1px;">Total Users</h6>
                    <h3 class="fw-bold mb-0 text-dark">{{ $totalUsers }}</h3>
                </div>
                <div class="badge-soft-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="bi bi-people fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold m-0">Recent Orders</h5>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">View All</a>
    </div>
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="text-muted">
                    <tr>
                        <th class="border-0 pb-3">Order ID</th>
                        <th class="border-0 pb-3">Customer</th>
                        <th class="border-0 pb-3">Date</th>
                        <th class="border-0 pb-3">Amount</th>
                        <th class="border-0 pb-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                    <tr>
                        <td class="fw-bold">{{ $order->order_number }}</td>
                        <td>{{ $order->user->name ?? 'Guest' }}</td>
                        <td class="text-muted">{{ $order->created_at->format('d M Y') }}</td>
                        <td class="fw-semibold text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td>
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
                            <span class="badge {{ $statusClass }} rounded-pill px-3 py-2">{{ ucfirst($order->status) }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">No orders found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
