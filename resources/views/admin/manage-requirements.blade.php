@extends('layouts.admin')

@section('title', 'Manage Requirements')

@section('content')
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <a href="{{ route('admin.requirements.create') }}" class="btn btn-primary mb-3">Add New Requirement</a>
            <a href="#" class="btn btn-outline-secondary mb-3" data-bs-toggle="collapse" data-bs-target="#archivedRequirements">View Archived Requirements</a>
            <div class="collapse mb-4" id="archivedRequirements">
                <div class="card card-body">
                    <h5>Archived Requirements</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover shadow-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($archivedRequirements as $requirement)
                                <tr>
                                    <td>{{ $requirement->name }}</td>
                                    <td>{!! $requirement->description !!}</td>
                                    <td>
                                        <form action="{{ route('admin.requirements.restore', $requirement->id) }}" method="POST" style="display:inline-block;">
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
            <div class="table-responsive">
                <table class="table table-bordered table-hover shadow-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requirements as $requirement)
                        <tr>
                            <td>{{ $requirement->name }}</td>
                            <td>{!! $requirement->description !!}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <a href="{{ route('admin.requirements.edit', $requirement) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.requirements.archive', $requirement) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to archive this requirement?');">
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
@endsection 