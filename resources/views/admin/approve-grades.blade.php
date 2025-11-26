@extends('layouts.admin')

@section('title', 'Approve Grades')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Pending Grade Approvals</h2>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="card">
        <div class="card-body">
            @if($pendingGrades->isEmpty())
                <p class="text-muted">No pending grades for approval.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Student</th>
                                <th>Subject</th>
                                <th>Grade</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingGrades as $grade)
                            <tr>
                                <td>{{ $grade->student->first_name ?? '' }} {{ $grade->student->last_name ?? '' }}</td>
                                <td>{{ $grade->subject->name ?? '' }}</td>
                                <td>{{ $grade->grade }}</td>
                                <td>
                                    <form action="{{ route('admin.approve-grades.approve', $grade->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm" title="Approve"><i class="bi bi-check-circle"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection 