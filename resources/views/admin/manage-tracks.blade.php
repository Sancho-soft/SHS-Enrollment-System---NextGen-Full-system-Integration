@extends('layouts.admin')

@section('title', '')

@section('content')
    <div class="card shadow-sm mb-4 mt-3">
        <div class="card-body">
            <a href="{{ route('admin.tracks.create') }}" class="btn btn-primary mb-3">Create New Track</a>
            <a href="#" class="btn btn-outline-secondary mb-3" data-bs-toggle="collapse" data-bs-target="#archivedTracks">View Archived Tracks</a>
            <div class="table-responsive">
                <table class="table align-middle table-bordered" style="background:#f8f9fa;">
                    <thead class="table-light">
                        <tr>
                            <th class="text-start" style="width: 18%;">Name</th>
                            <th class="text-start">Strands</th>
                            <th class="text-start" style="width: 18%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tracks as $index => $track)
                        <tr>
                            <td class="fw-semibold">{{ $track['name'] }}</td>
                            <td>
                                @php
                                    $strands = $track['strands'];
                                    if (is_string($strands) && (substr($strands, 0, 1) === '[' || substr($strands, 0, 1) === '{')) {
                                        $decoded = json_decode($strands, true);
                                        if (json_last_error() === JSON_ERROR_NONE) {
                                            $strands = implode('', $decoded);
                                        }
                                    }
                                @endphp
                                <div class="ps-2">{!! $strands !!}</div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <a href="{{ route('admin.tracks.edit', $track['id']) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.tracks.archive', $track['id']) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to archive this track?');">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm" title="Archive"><i class="bi bi-archive"></i></button>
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
    <div class="collapse mb-4" id="archivedTracks">
        <div class="card card-body">
            <h5>Archived Tracks</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-hover shadow-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($archivedTracks as $track)
                        <tr>
                            <td>{{ $track->name }}</td>
                            <td>
                                <form action="{{ route('admin.tracks.restore', $track->id) }}" method="POST" style="display:inline-block;">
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