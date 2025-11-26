@extends('layouts.admin')

@section('title', 'Manage Strands')

@section('content')
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <a href="{{ route('admin.strands.create') }}" class="btn btn-primary mb-3">Add New Strand</a>
            <a href="#" class="btn btn-outline-secondary mb-3" data-bs-toggle="collapse" data-bs-target="#archivedStrands">View Archived Strands</a>
            <div class="collapse mb-4" id="archivedStrands">
                <div class="card card-body">
                    <h5>Archived Strands</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover shadow-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Track</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($archivedStrands as $strand)
                                <tr>
                                    <td>{{ $strand->name }}</td>
                                    <td>{{ $strand->track ? $strand->track->name : '' }}</td>
                                    <td>
                                        <form action="{{ route('admin.strands.restore', $strand->id) }}" method="POST" style="display:inline-block;">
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
                            <th>Track</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($strands as $strand)
                        <tr>
                            <td>{{ $strand->name }}</td>
                            <td>{{ $strand->track ? $strand->track->name : '' }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <a href="{{ route('admin.strands.edit', $strand->id) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.strands.archive', $strand->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to archive this strand?');">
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
