@extends('layouts.admin')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold m-0">Messages</h2>
    <p class="text-muted">View messages and inquiries sent by users.</p>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted">
                    <tr>
                        <th class="px-4 py-3 border-0">Sender</th>
                        <th class="py-3 border-0">Subject</th>
                        <th class="py-3 border-0">Message</th>
                        <th class="py-3 border-0">Date Received</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contacts as $contact)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="fw-bold text-dark">{{ $contact->name }}</div>
                            <div class="text-muted small">{{ $contact->email }}</div>
                            @if($contact->user_id)
                                <span class="badge bg-primary bg-opacity-10 text-primary mt-1" style="font-size: 0.65rem;">Registered User</span>
                            @endif
                        </td>
                        <td class="py-3 fw-semibold">{{ $contact->subject }}</td>
                        <td class="py-3 text-muted">
                            <div style="max-width: 300px; max-height: 100px; overflow-y: auto; font-size: 0.9rem;">
                                {{ $contact->message }}
                            </div>
                        </td>
                        <td class="py-3 text-muted">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-calendar3"></i>
                                {{ $contact->created_at->format('d M Y, H:i') }}
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <i class="bi bi-envelope-open fs-1 d-block mb-3"></i>
                            <p>No messages received yet.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $contacts->links() }}
</div>
@endsection
