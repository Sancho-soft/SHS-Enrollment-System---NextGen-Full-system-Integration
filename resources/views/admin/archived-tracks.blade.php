@extends('layouts.admin')

@section('title', 'Manage Archives')

@section('content')
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover shadow-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Strands</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tracks as $item)
                        <tr>
                            <td>{{ $item['track']['name'] }}</td>
                            <td>
                                @if(is_string($item['track']['strands']))
                                    {!! $item['track']['strands'] !!}
                                @elseif(is_array($item['track']['strands']))
                                    <ul class="list-unstyled">
                                        @foreach($item['track']['strands'] as $strand)
                                            <li>{{ $strand }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    {{ $item['track']['strands'] }}
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.tracks.restore', $item['id']) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-primary">Restore</button>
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