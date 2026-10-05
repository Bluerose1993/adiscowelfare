@extends('layouts.app', ['title' => 'My Locker'])

@section('content')
<div class="card"><div class="card-body"><h4>Current Locker: <span class="badge badge-{{ $staff->locker_number ? 'success' : 'secondary' }}">{{ $staff->locker_number ?: 'Not assigned' }}</span></h4><p class="text-muted">Apply for a locker below. An administrator will review the request and assign an available locker.</p><form method="post" action="{{ route('staff.lockers.store') }}">@csrf<div class="row"><div class="col-md-10 form-group"><label>Notes</label><input name="notes" class="form-control" placeholder="Optional request details"></div><div class="col-md-2 form-group d-flex align-items-end"><button class="btn btn-primary btn-block">Apply</button></div></div></form></div></div>
<div class="card">
    <div class="card-header"><h3 class="card-title">Application History</h3></div>
    <div class="card-body table-responsive">
        <table class="table">
            <thead><tr><th>Date</th><th>Status</th><th>Assigned Locker</th><th>Admin Note</th></tr></thead>
            <tbody>
                @forelse($requests as $lockerRequest)
                    @php($isCurrentApproval = $lockerRequest->status === \App\Models\LockerRequest::STATUS_APPROVED && $lockerRequest->id == $currentApprovalId)
                    <tr>
                        <td>{{ $lockerRequest->created_at->format('Y-m-d') }}</td>
                        <td><span class="badge badge-{{ $lockerRequest->status === 'approved' ? 'success' : ($lockerRequest->status === 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($lockerRequest->status) }}</span></td>
                        <td>
                            @if($isCurrentApproval)
                                <strong>{{ $staff->locker_number ?: 'Not currently assigned' }}</strong>
                                @if($staff->locker_number !== $lockerRequest->assigned_locker_number)
                                    <small class="d-block text-muted">Originally assigned: {{ $lockerRequest->assigned_locker_number ?: 'None' }}</small>
                                @endif
                            @elseif($lockerRequest->status === \App\Models\LockerRequest::STATUS_APPROVED)
                                {{ $lockerRequest->assigned_locker_number ?: '-' }}
                                <small class="d-block text-muted">Previous assignment</small>
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $lockerRequest->review_notes ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-muted">No locker applications yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
