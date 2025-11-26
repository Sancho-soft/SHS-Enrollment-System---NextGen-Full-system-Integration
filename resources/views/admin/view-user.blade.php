@extends('layouts.admin')

@section('title', 'User Details')

@section('content')
<div class="container d-flex flex-column align-items-center justify-content-center" style="min-height: 80vh;">
    <a href="{{ route('admin.users.pending') }}" class="btn btn-secondary mb-4 align-self-start">
        <i class="bi bi-arrow-left"></i> Back to Pending Users
    </a>
    <div class="card shadow-lg w-100" style="max-width: 700px;">
        <div class="card-body">
            <h2 class="h3 fw-bold mb-2 text-center">User Details</h2>
            <p class="text-muted text-center mb-4">Review user information before approval</p>

            <div class="mb-4 text-center">
                <span class="fs-4 fw-semibold">{{ $user->name }}</span>
            </div>

            <div class="mb-4">
                <h5 class="fw-bold mb-3">Basic Information</h5>
                <table class="table table-borderless mb-0">
                    <tbody>
                        <tr>
                            <th class="w-40">Full Name</th>
                            <td>{{ $user->name }}</td>
                        </tr>
                        <tr>
                            <th>Email Address</th>
                            <td>{{ $user->email }}</td>
                        </tr>
                        <tr>
                            <th>Registration Date</th>
                            <td>{{ $user->created_at->format('F d, Y \\a\\t g:i A') }}</td>
                        </tr>
                        <tr>
                            <th>User Type</th>
                            <td>
                                @if($user->is_student)
                                    <span class="badge bg-primary">Student</span>
                                @endif
                                @if($user->is_instructor)
                                    <span class="badge bg-success">Instructor</span>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            @if($user->student)
            <div class="mb-4">
                <h5 class="fw-bold mb-3">Student Information</h5>
                <table class="table table-borderless mb-0">
                    <tbody>
                        <tr>
                            <th class="w-40">First Name</th>
                            <td>{{ $user->student->first_name }}</td>
                        </tr>
                        <tr>
                            <th>Last Name</th>
                            <td>{{ $user->student->last_name }}</td>
                        </tr>
                        @if($user->student->middle_name)
                        <tr>
                            <th>Middle Name</th>
                            <td>{{ $user->student->middle_name }}</td>
                        </tr>
                        @endif
                        <tr>
                            <th>Track</th>
                            <td>{{ $user->student->track->name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Strand</th>
                            <td>{{ $user->student->strand->name ?? 'N/A' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            @endif

            <div class="d-flex justify-content-center gap-3 mt-4">
                <form action="{{ route('admin.users.approve', $user->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success px-4"><i class="bi bi-check-circle me-2"></i>Approve User</button>
                </form>
                <button type="button" class="btn btn-danger px-4" onclick="showRejectModal()"><i class="bi bi-x-circle me-2"></i>Reject User</button>
            </div>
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
      <form action="{{ route('admin.users.reject', $user->id) }}" method="POST">
        @csrf
        <div class="modal-body">
          <p>Are you sure you want to reject <span class="fw-bold">{{ $user->name }}</span>?</p>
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
function showRejectModal() {
    var modal = new bootstrap.Modal(document.getElementById('rejectModal'));
    modal.show();
}
</script>
@endsection 