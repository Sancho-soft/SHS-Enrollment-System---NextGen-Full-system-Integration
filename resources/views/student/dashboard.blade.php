<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Student Dashboard - Senior Highschool Enrollment System</title>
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
        .dashboard-section-card {
            margin-bottom: 1.2rem;
        }
        .dashboard-section-card .card-header {
            border-radius: 16px 16px 0 0;
            font-size: 1.25rem;
            font-weight: 600;
            padding: 1.25rem 1.5rem;
        }
        .dashboard-section-card .card-body {
            padding: 1.2rem 1rem;
        }
        .list-group-item {
            border: none;
            border-radius: 8px;
            margin-bottom: 0.5rem;
            background: #f6f7fa;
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
            .dashboard-section-card .card-body { padding: 0.7rem 0.3rem; }
            .dashboard-header { font-size: 1.2rem; margin-bottom: 1rem; margin-top: 1rem; }
        }
        .requirement-card {
            padding: 0.5rem 0.7rem !important;
            min-height: 120px;
        }
        .requirement-card .card-title {
            font-size: 1rem;
            margin-bottom: 0.3rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
        }
        .requirement-card .card-text {
            font-size: 0.92rem;
            line-height: 1.3;
            max-height: 2.6em;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: normal;
        }
        .requirement-card .card-text[title] {
            cursor: help;
        }
        .row, .g-3 {
            --bs-gutter-x: 0.3rem !important;
            --bs-gutter-y: 0.3rem !important;
        }
        .requirement-card:hover {
            box-shadow: 0 4px 24px rgba(0,123,255,0.10);
            background: #e9f5ff;
        }
        .requirement-card, .requirement-card * {
            word-break: break-word !important;
            white-space: normal !important;
            overflow-wrap: break-word !important;
        }
        .card-body, .card-title, .card-text {
            word-break: break-word !important;
            white-space: normal !important;
            overflow-wrap: break-word !important;
        }
        .row, .col, .col-12, .col-md-6, .col-lg-4 {
            overflow: visible !important;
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
        <div class="dashboard-header">Student Dashboard</div>
        <div class="row mb-4">
            <div class="col-12">
                <div class="card dashboard-section-card mb-4">
                    <div class="card-header bg-primary text-white">
                        Tracks and Strands
                    </div>
                    <div class="card-body">
                        @php
                            $studentModel = auth()->user()->student ?? null;
                            $strand = $studentModel && isset($studentModel->strand_id) ? $studentModel->strand : null;
                        @endphp
                        @if($strand)
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item"><strong>Strand:</strong> {{ $strand->name }}</li>
                                @if($strand->track)
                                    <li class="list-group-item"><strong>Track:</strong> {{ $strand->track->name }}</li>
                                @endif
                            </ul>
                        @else
                            <div class="alert alert-warning mb-0">No strand assigned. Please contact the registrar.</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card dashboard-section-card">
                    <div class="card-header bg-info text-white d-flex align-items-center">
                        <i class="bi bi-clipboard-check me-2" style="font-size:1.5rem;"></i>
                        <span>School Requirements</span>
                    </div>
                    <div class="card-body">
                        @if($requirements->isEmpty())
                            <p class="text-muted">No requirements have been set by the admin yet.</p>
                        @else
                            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
                                @foreach($requirements as $requirement)
                                    <div class="col d-flex">
                                        <div class="card h-100 shadow-sm border-0 requirement-card flex-fill w-100">
                                            <div class="card-body d-flex flex-column justify-content-between">
                                                <div>
                                                    <h5 class="card-title mb-2 text-primary" title="{{ $requirement->name }}"><i class="bi bi-file-earmark-text me-2"></i>{{ $requirement->name }}</h5>
                                                    <p class="card-text text-muted small mb-0" title="{{ $requirement->description }}">{!! $requirement->description !!}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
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
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-enroll').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var id = this.getAttribute('data-id');
            this.classList.add('d-none');
            this.nextElementSibling.classList.remove('d-none');
            document.getElementById('subject-input-' + id).value = id;
        });
    });
    document.querySelectorAll('.btn-cancel').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var id = this.getAttribute('data-id');
            this.classList.add('d-none');
            this.previousElementSibling.classList.remove('d-none');
            document.getElementById('subject-input-' + id).value = '';
        });
    });
});
</script>
</body>
</html>