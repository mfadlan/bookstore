@extends('layouts.admin')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold m-0">Registered Users</h2>
    <p class="text-muted">Manage all registered users in the system.</p>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted">
                    <tr>
                        <th class="px-4 py-3 border-0">User ID</th>
                        <th class="py-3 border-0">Name</th>
                        <th class="py-3 border-0">Email</th>
                        <th class="py-3 border-0">Role</th>
                        <th class="py-3 border-0">Registered At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td class="px-4 py-3 fw-bold text-muted">#{{ $user->id }}</td>
                        <td class="py-3 fw-bold">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; font-weight: bold;">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                {{ $user->name }}
                            </div>
                        </td>
                        <td class="py-3">{{ $user->email }}</td>
                        <td class="py-3">
                            <span class="badge {{ $user->role == 'admin' ? 'bg-danger' : 'bg-primary' }} rounded-pill px-3 py-2">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="py-3 text-muted">{{ $user->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-people fs-1 d-block mb-3"></i>
                            <p>No users found.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $users->links() }}
</div>
@endsection
