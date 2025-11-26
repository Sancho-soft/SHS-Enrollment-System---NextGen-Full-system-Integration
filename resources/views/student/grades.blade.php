<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Grades - Senior Highschool Enrollment System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f4f6f8; }
        html, body {
            overflow-x: hidden !important;
            box-sizing: border-box;
            max-width: 100vw;
        }
        .container-fluid, .main-content, .row, .col, .col-12, .col-md-6, .col-lg-4 {
            max-width: 100vw !important;
            min-width: 0 !important;
            box-sizing: border-box;
        }
        .sidebar {
            background: #23272b;
            color: #fff;
            min-width: 250px;
            max-width: 250px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            display: flex;
            flex-direction: column;
            z-index: 100;
            box-shadow: 2px 0 8px rgba(0,0,0,0.04);
        }
        .sidebar .sidebar-header {
            padding: 2rem 1.5rem 1rem 1.5rem;
            font-size: 1.3rem;
            font-weight: 700;
            color: #ffc107;
            letter-spacing: 1px;
            border-bottom: 1px solid #343a40;
        }
        .sidebar-nav {
            flex: 1;
            padding: 1.5rem 0;
        }
        .sidebar-nav .nav-link {
            color: #fff;
            font-size: 1.08rem;
            padding: 0.75rem 2rem;
            display: flex;
            align-items: center;
            border-left: 4px solid transparent;
            border-radius: 0 20px 20px 0;
            margin-bottom: 0.25rem;
            transition: background 0.2s, color 0.2s, border-color 0.2s;
        }
        .sidebar-nav .nav-link.active, .sidebar-nav .nav-link:hover {
            background: #181b1f;
            color: #ffc107;
            border-left: 4px solid #ffc107;
        }
        .sidebar-nav .nav-link .bi {
            margin-right: 1rem;
            font-size: 1.3rem;
        }
        .sidebar-footer {
            padding: 1.5rem 2rem;
            border-top: 1px solid #343a40;
        }
        .sidebar-footer .btn {
            width: 100%;
            font-weight: 600;
            border-radius: 8px;
            border: 1.5px solid #ffc107;
            color: #ffc107;
            background: transparent;
            transition: background 0.2s, color 0.2s;
        }
        .sidebar-footer .btn:hover {
            background: #ffc107;
            color: #23272b;
        }
        .main-content {
            margin-left: 250px;
            padding: 0;
            width: 100vw;
            min-height: 100vh;
            background: #f8fafc;
            max-width: 100vw;
            overflow-x: hidden;
        }
        .dashboard-container {
            width: 100%;
            max-width: 1600px;
            margin-left: 0;
            margin-right: auto;
            padding: 0 1.2rem;
            box-sizing: border-box;
        }
        .dashboard-header {
            font-size: 1.3rem;
            margin-bottom: 1rem;
            margin-top: 1rem;
        }
        .dashboard-section-card, .requirement-card, .card {
            min-width: 0 !important;
            max-width: 100% !important;
            box-sizing: border-box;
        }
        .row, .g-3 {
            --bs-gutter-x: 0.5rem !important;
            --bs-gutter-y: 0.5rem !important;
        }
        .badge {
            font-size: 1rem;
            padding: 0.5em 1em;
            border-radius: 8px;
        }
        @media (max-width: 1700px) {
            .dashboard-container { max-width: 98vw; }
        }
        @media (max-width: 900px) {
            .main-content { margin-left: 0; padding: 0; }
            .dashboard-container { max-width: 100vw; padding: 0 0.3rem; }
            .sidebar { position: static; width: 100vw; max-width: 100vw; min-width: 0; height: auto; }
        }
        .bg-yellow { background-color: #ffe066 !important; color: #23272b !important; }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="sidebar-header">SHS Portal</div>
    <div class="sidebar-nav">
        <a href="{{ route('student.profile.edit') }}" class="nav-link{{ request()->routeIs('student.profile.edit') ? ' active' : '' }}">
            <i class="bi bi-person-circle"></i> Student Profile
        </a>
        <a href="{{ route('student.dashboard') }}" class="nav-link{{ request()->routeIs('student.dashboard') ? ' active' : '' }}">
            <i class="bi bi-speedometer2"></i> Student Dashboard
        </a>
        <a href="{{ route('student.subjects') }}" class="nav-link{{ request()->routeIs('student.subjects') ? ' active' : '' }}">
            <i class="bi bi-journal-bookmark"></i> Subjects
        </a>
        <a href="{{ route('student.enroll.subjects') }}" class="nav-link{{ request()->routeIs('student.enroll.subjects') ? ' active' : '' }}">
            <i class="bi bi-journal-plus"></i> Enroll Subjects
        </a>
        <a href="{{ route('student.grades') }}" class="nav-link{{ request()->routeIs('student.grades') ? ' active' : '' }}">
            <i class="bi bi-clipboard-data"></i> View Grades
        </a>
    </div>
    <div class="sidebar-footer mt-auto">
        <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Are you sure you want to logout?');">
            @csrf
            <button type="submit" class="btn">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>
</div>
<div class="main-content">
    <div class="dashboard-container">
        <main class="container-fluid py-4 flex-grow-1">
            <div class="dashboard-header d-flex align-items-center mb-3">
                <i class="bi bi-clipboard-data me-2" style="font-size:2rem;color:#ffc107;"></i>
                <span>My Grades</span>
            </div>
            <div class="row mb-4">
                <div class="col-12 col-md-6 col-lg-4 mb-2">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body text-center">
                            <div class="fw-bold" style="font-size:1.1rem;">Total Subjects</div>
                            <div style="font-size:2.2rem;color:#23272b;">{{ $grades->count() }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-2">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body text-center">
                            <div class="fw-bold" style="font-size:1.1rem;">Average Grade</div>
                            <div style="font-size:2.2rem;color:#23272b;">
                                @if($grades->count())
                                    {{ number_format($grades->avg('grade'), 2) }}
                                @else
                                    N/A
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @if($grades->count())
                <div class="col-12 col-lg-4 mb-2">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body text-center">
                            <div class="fw-bold" style="font-size:1.1rem;">Legend</div>
                            <div class="d-flex justify-content-center align-items-center flex-wrap gap-2 mt-2">
                                <span class="badge bg-danger text-white" title="Failed (1-74)">1-74</span>
                                <span class="badge bg-warning text-dark" title="Needs Improvement (75-80)">75-80</span>
                                <span class="badge bg-yellow text-dark" title="Satisfactory (81-86)">81-86</span>
                                <span class="badge bg-success text-white" title="Outstanding (87-100)">87-100</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card dashboard-section-card shadow-sm border-0">
                        <div class="card-header bg-white d-flex align-items-center" style="border-radius:16px 16px 0 0;">
                            <i class="bi bi-journal-bookmark me-2" style="font-size:1.5rem;color:#23272b;"></i>
                            <span style="font-size:1.2rem;font-weight:600;">Subject Grades</span>
                        </div>
                        <div class="card-body">
                            @if($grades->isEmpty())
                                <p class="text-muted">No grades have been assigned yet.</p>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-hover table-striped align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="min-width:180px;">Subject</th>
                                                <th style="min-width:120px;">Grade</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($grades as $grade)
                                            <tr>
                                                <td style="font-size:1.08rem;">{{ $grade->subject->name ?? 'N/A' }}</td>
                                                <td>
                                                    @php
                                                        $color = '';
                                                        $desc = '';
                                                        if ($grade->grade <= 74) {
                                                            $color = 'bg-danger text-white'; $desc = 'Failed';
                                                        } elseif ($grade->grade <= 80) {
                                                            $color = 'bg-warning text-dark'; $desc = 'Needs Improvement';
                                                        } elseif ($grade->grade <= 86) {
                                                            $color = 'bg-yellow text-dark'; $desc = 'Satisfactory';
                                                        } elseif ($grade->grade <= 100) {
                                                            $color = 'bg-success text-white'; $desc = 'Outstanding';
                                                        }
                                                    @endphp
                                                    <span class="badge {{ $color }}" style="font-size:1.3rem;min-width:64px;display:inline-block;" title="{{ $desc }}">
                                                        {{ $grade->grade }}
                                                    </span>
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
            </div>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 