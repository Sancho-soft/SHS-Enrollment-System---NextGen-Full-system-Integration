@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0 bg-light">
                <div class="card-body py-3">
                    <span class="fs-5 text-muted">Welcome, Admin User!</span>
                </div>
            </div>
        </div>
    </div>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mb-5">
        @foreach ([
            ['title' => 'Total Users', 'value' => $totalUsers, 'class' => ''],
            ['title' => 'Pending Users', 'value' => $pendingUsers, 'class' => 'text-warning', 'link' => route('admin.users.pending')],
            ['title' => 'Total Tracks', 'value' => $totalTracks, 'class' => ''],
            ['title' => 'Total Strands', 'value' => $totalStrands, 'class' => ''],
            ['title' => 'Total Subjects', 'value' => $totalSubjects, 'class' => ''],
            ['title' => 'Pending Requirements', 'value' => $pendingRequirements, 'class' => 'text-danger'],
            ['title' => 'Total Enrollments', 'value' => $totalEnrollments, 'class' => ''],
            ['title' => 'Pending Enrollments', 'value' => $pendingEnrollments, 'class' => 'text-warning'],
            ['title' => 'Approved Enrollments', 'value' => $approvedEnrollments, 'class' => 'text-success'],
            ['title' => 'Rejected Enrollments', 'value' => $rejectedEnrollments, 'class' => 'text-danger'],
        ] as $card)
        <div class="col">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <h3 class="card-title fs-6 text-muted">{{ $card['title'] }}</h3>
                    @if(isset($card['link']))
                        <a href="{{ $card['link'] }}" class="text-decoration-none">
                            <p class="card-text fs-3 {{ $card['class'] }}">{{ $card['value'] }}</p>
                        </a>
                    @else
                        <p class="card-text fs-3 {{ $card['class'] }}">{{ $card['value'] }}</p>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white fw-bold fs-5">Students per Strand</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Strand</th>
                            <th>Track</th>
                            <th>Students</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($studentsPerStrand as $strand)
                        <tr>
                            <td>{{ $strand['strand'] }}</td>
                            <td>
                                @if(Str::contains($strand['track'], ['<ul', '<li', '<br', '<b', '<strong', '<em', '<p', '</']))
                                    {!! $strand['track'] !!}
                                @elseif(Str::startsWith(trim($strand['track']), '{') || Str::startsWith(trim($strand['track']), '['))
                                    <pre>{{ json_encode(json_decode($strand['track']), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                @else
                                    {{ $strand['track'] }}
                                @endif
                            </td>
                            <td>{{ $strand['students'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection