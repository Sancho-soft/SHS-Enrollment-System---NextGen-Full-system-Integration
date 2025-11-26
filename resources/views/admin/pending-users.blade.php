@extends('layouts.admin')

@section('title', 'Pending User Approvals')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card shadow-lg w-100" style="max-width: 900px;">
        <div class="card-body">
            <h1 class="h3 fw-bold mb-3 text-center">Pending User Approvals</h1>
            <p class="text-muted text-center mb-4">Review and approve or reject new user registrations</p>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($pendingUsers->count() > 0)
                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>User</th>
                                <th>Email</th>
                                <th>Type</th>
                                <th>Student Details</th>
                                <th>Registered</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingUsers as $user)
                            <tr>
                                <td class="fw-semibold">{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if($user->is_student)
                                        <span class="badge bg-primary">Student</span>
                                    @endif
                                    @if($user->is_instructor)
                                        <span class="badge bg-success">Instructor</span>
                                    @endif
                                </td>
                                <td>
                                    @if($user->student)
                                        <div><strong>Track:</strong> {{ $user->student->track->name ?? 'N/A' }}</div>
                                        <div><strong>Strand:</strong> {{ $user->student->strand->name ?? 'N/A' }}</div>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>{{ $user->created_at->format('M d, Y H:i') }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.users.view', $user->id) }}" class="btn btn-outline-info btn-sm" title="View"><i class="bi bi-eye"></i></a>
                                        <form action="{{ route('admin.users.approve', $user->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm" title="Approve" onclick="return confirm('Approve this user?')"><i class="bi bi-check-circle"></i></button>
                                        </form>
                                        <button type="button" class="btn btn-danger btn-sm" title="Reject" onclick="showRejectModal({{ $user->id }}, '{{ $user->name }}')"><i class="bi bi-x-circle"></i></button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <svg class="mb-3" width="64" height="64" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <h3 class="fw-bold mb-2">No Pending Approvals</h3>
                    <p class="text-muted">All user registrations have been processed.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="rejectModalLabel">Reject User Registration</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="rejectForm" method="POST">
        @csrf
        <div class="modal-body">
          <p>Are you sure you want to reject <span id="userName" class="fw-bold"></span>?</p>
          <div class="mb-3">
            <label for="rejection_reason" class="form-label">Reason for rejection (optional)</label>
            <textarea id="rejection_reason" name="rejection_reason" rows="3" class="form-control" placeholder="Provide a reason for rejection..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-danger">Reject User</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function showRejectModal(userId, userName) {
    document.getElementById('userName').textContent = userName;
    document.getElementById('rejectForm').action = `/admin/users/${userId}/reject`;
    var modal = new bootstrap.Modal(document.getElementById('rejectModal'));
    modal.show();
}
</script>
@endsection 