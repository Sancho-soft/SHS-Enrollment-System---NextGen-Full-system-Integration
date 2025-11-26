@extends('layouts.admin')

@section('title', 'Manage Subjects')

@section('content')
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <a href="{{ route('admin.subjects.create') }}" class="btn btn-primary mb-3">Add New Subject</a>
            <a href="#" class="btn btn-outline-secondary mb-3" data-bs-toggle="collapse" data-bs-target="#archivedSubjects">View Archived Subjects</a>
            <div class="table-responsive">
                <table class="table table-bordered table-hover shadow-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Instructor</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($subjects as $subject)
                        <tr>
                            <td>{{ $subject->name }}</td>
                            <td>{!! $subject->description !!}</td>
                            <td>{{ $subject->instructor ? $subject->instructor->email : '' }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <a href="{{ route('admin.subjects.edit', $subject) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.subjects.archive', $subject->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to archive this subject?');">
                                        @csrf
                                        <button type="submit" class="btn btn-secondary btn-sm" title="Archive"><i class="bi bi-archive"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="collapse mb-4" id="archivedSubjects">
        <div class="card card-body">
            <h5>Archived Subjects</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-hover shadow-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Instructor</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($archivedSubjects as $subject)
                        <tr>
                            <td>{{ $subject->name }}</td>
                            <td>{!! $subject->description !!}</td>
                            <td>{{ $subject->instructor ? $subject->instructor->email : '' }}</td>
                            <td>
                                <form action="{{ route('admin.subjects.restore', $subject->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-sm">Restore</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection 