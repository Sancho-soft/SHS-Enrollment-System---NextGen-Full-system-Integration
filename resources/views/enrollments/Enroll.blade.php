<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Enrollments - Senior Highschool Enrollment System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <h1 class="mb-4 text-center">Manage Enrollments</h1>
        <a href="{{ route('dashboard') }}" class="btn btn-primary mb-3">Back to Dashboard</a>
        <div class="table-responsive">
            <table class="table table-bordered table-hover shadow-sm">
                <thead class="table-light">
                    <tr>
                        <th>Student</th>
                        <th>Strand</th>
                        <th>Status</th>
                        <th>Birth Certificate</th>
                        <th>Report Card</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($enrollments as $enrollment)
                    <tr>
                        <td>{{ $enrollment->student->first_name }} {{ $enrollment->student->last_name }}</td>
                        <td>{{ $enrollment->course->name }}</td>
                        <td>
                            <span class="badge bg-{{ $enrollment->status === 'approved' ? 'success' : ($enrollment->status === 'pending' ? 'warning' : 'danger') }}">{{ ucfirst($enrollment->status) }}</span>
                        </td>
                        <td>
                            @if($enrollment->birth_certificate)
                                <a href="{{ asset('storage/' . $enrollment->birth_certificate) }}" target="_blank">Download</a>
                            @else
                                N/A
                            @endif
                        </td>
                        <td>
                            @if($enrollment->report_card)
                                <a href="{{ asset('storage/' . $enrollment->report_card) }}" target="_blank">Download</a>
                            @else
                                N/A
                            @endif
                        </td>
                        <td>
                            @if($enrollment->status === 'pending')
                                <form action="{{ route('enrollments.approve', $enrollment) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-warning btn-sm mb-1">Approve</button>
                                </form>
                                <form action="{{ route('enrollments.reject', $enrollment) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm mb-1">Reject</button>
                                </form>
                            @endif
                            <form action="{{ route('enrollments.destroy', $enrollment) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
