<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Instructor Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f4f6f8; }
        .sidebar { background: #23272b; color: #fff; min-width: 250px; max-width: 250px; height: 100vh; position: fixed; left: 0; top: 0; display: flex; flex-direction: column; z-index: 100; box-shadow: 2px 0 8px rgba(0,0,0,0.04); }
        .sidebar .sidebar-header { padding: 1.5rem 1.5rem 1rem 1.5rem; font-size: 1.5rem; font-weight: 800; color: #ffc107; letter-spacing: 1px; border-bottom: 1px solid #343a40; transition: background 0.2s; cursor: pointer; }
        .sidebar .sidebar-header:hover { background: #181b1f; }
        .sidebar-nav { flex: 1; padding: 1.5rem 0.5rem 1.5rem 0.5rem; }
        .sidebar-nav .nav-link { color: #fff; font-size: 1.08rem; padding: 0.85rem 2rem; display: flex; align-items: center; border-left: 4px solid transparent; border-radius: 0 20px 20px 0; margin-bottom: 0.5rem; transition: background 0.2s, color 0.2s, border-color 0.2s; }
        .sidebar-nav .nav-link.active, .sidebar-nav .nav-link:hover { background: #181b1f; color: #ffc107; border-left: 4px solid #ffc107; }
        .sidebar-nav .nav-link .bi { margin-right: 1rem; font-size: 1.3rem; }
        .sidebar-footer { padding: 1.2rem 2rem 1.5rem 2rem; border-top: 1px solid #343a40; }
        .sidebar-footer .btn { width: 100%; font-weight: 600; border-radius: 8px; border: 1.5px solid #ffc107; color: #ffc107; background: transparent; transition: background 0.2s, color 0.2s; }
        .sidebar-footer .btn:hover { background: #ffc107; color: #23272b; }
        .main-content { margin-left: 250px; padding: 2.5rem 0 2.5rem 0; width: 100%; min-height: 100vh; background: #f8fafc; display: flex; flex-direction: column; align-items: center; }
        .instructor-content-card { background: #fff; border-radius: 16px; box-shadow: 0 4px 24px rgba(0,0,0,0.10); padding: 2rem 2.5rem 2rem 2.5rem; width: 100%; max-width: 1700px; min-height: 60vh; margin-bottom: 1.5rem; }
        .instructor-title { font-size: 2rem; font-weight: 800; color: #23272b; margin-bottom: 1.2rem; letter-spacing: 1px; }
        .dashboard-welcome { font-size: 1.1rem; font-weight: 500; color: #23272b; margin-bottom: 1.5rem; }
        .dashboard-cards { display: flex; gap: 1.2rem; flex-wrap: wrap; margin-bottom: 1.5rem; justify-content: flex-start; }
        .dashboard-card { background: #f9fafb; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); padding: 1.1rem 1.2rem; min-width: 220px; flex: 1 1 0; display: flex; align-items: center; gap: 1rem; max-width: 600px; }
        .dashboard-card .bi { font-size: 1.7rem; color: #ffc107; }
        .dashboard-card .card-label { font-size: 1rem; color: #23272b; font-weight: 700; }
        .dashboard-card .card-value { font-size: 1.3rem; font-weight: 800; color: #23272b; }
        .dashboard-section-title { font-size: 1.1rem; font-weight: 700; color: #23272b; margin-bottom: 0.7rem; margin-top: 1.5rem; }
        .recent-grades-table { background: #fff; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
        .recent-grades-table table { margin-bottom: 0; }
        @media (max-width: 1800px) { .instructor-content-card { max-width: 100%; } }
        @media (max-width: 900px) { .main-content { margin-left: 0; padding: 0.5rem; } .sidebar { position: static; width: 100vw; max-width: 100vw; min-width: 0; height: auto; } .instructor-content-card { padding: 1rem 0.5rem; } .dashboard-cards { flex-direction: column; gap: 1rem; } .dashboard-card { max-width: 100%; } }
    </style>
</head>
<body class="bg-light">
    <div class="sidebar">
        <div class="sidebar-header">Instructor Portal</div>
        <div class="sidebar-nav">
            <a href="{{ route('instructor.profile.edit') }}" class="nav-link{{ request()->routeIs('instructor.profile.edit') ? ' active' : '' }}">
                <i class="bi bi-person-circle"></i> Instructor Profile
            </a>
            <a href="{{ route('instructor.dashboard') }}" class="nav-link active"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="{{ route('instructor.students.index') }}" class="nav-link"><i class="bi bi-people"></i> Manage Students</a>
            <a href="{{ route('instructor.subjects.index') }}" class="nav-link"><i class="bi bi-journal-bookmark"></i> Manage Subjects</a>
            <a href="{{ route('instructor.grades.index') }}" class="nav-link"><i class="bi bi-clipboard-data"></i> Manage Grades</a>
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
        <main class="instructor-content-card">
            <div class="instructor-title">Instructor Dashboard</div>
            <div class="dashboard-welcome">Welcome, {{ Auth::user()->first_name }}! Here you can manage your subjects, students, and grades efficiently.</div>
            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <i class="bi bi-journal-bookmark"></i>
                    <div>
                        <div class="card-label">My Subjects</div>
                        <div class="card-value">{{ $subjectsCount ?? 0 }}</div>
                    </div>
                </div>
                <div class="dashboard-card">
                    <i class="bi bi-people"></i>
                    <div>
                        <div class="card-label">My Students</div>
                        <div class="card-value">{{ $studentsCount ?? 0 }}</div>
                    </div>
                </div>
                <div class="dashboard-card">
                    <i class="bi bi-clipboard-data"></i>
                    <div>
                        <div class="card-label">Recent Grades</div>
                        <div class="card-value">{{ $recentGradesCount ?? 0 }}</div>
                    </div>
                </div>
            </div>
            <div class="dashboard-section-title">Recent Grades</div>
            <div class="table-responsive recent-grades-table">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Student</th>
                            <th>Subject</th>
                            <th>Grade</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentGrades ?? [] as $grade)
                        <tr>
                            <td>{{ $grade->student->first_name }} {{ $grade->student->last_name }}</td>
                            <td>{{ $grade->subject->name }}</td>
                            <td>{{ $grade->grade }}</td>
                            <td>{{ $grade->created_at->format('M d, Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center">No recent grades found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
        </div>
    </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 