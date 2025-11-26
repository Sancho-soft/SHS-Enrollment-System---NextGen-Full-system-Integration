<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Subjects - Senior Highschool Enrollment System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f4f6f8; }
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
            width: 100%;
            min-height: 100vh;
            background: #f8fafc;
        }
        .subjects-header {
            font-size: 2rem;
            font-weight: 700;
            color: #23272b;
            margin-bottom: 2rem;
            margin-top: 2.5rem;
            text-align: left;
            letter-spacing: 1px;
        }
        .subjects-toolbar {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            padding: 1.5rem 2rem 1rem 2rem;
            margin-bottom: 2rem;
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            align-items: center;
        }
        .subjects-toolbar .form-control,
        .subjects-toolbar .form-select {
            min-width: 180px;
            max-width: 260px;
        }
        .subjects-toolbar .btn {
            background: #23272b;
            color: #fff;
            border-radius: 8px;
            font-weight: 600;
        }
        .subjects-toolbar .btn.active {
            background: #ffc107;
            color: #23272b;
        }
        .subjects-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }
        .subject-card {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            min-height: 340px;
        }
        .subject-card img {
            width: 100%;
            height: 140px;
            object-fit: cover;
        }
        .subject-card-body {
            padding: 1.2rem 1.5rem 1rem 1.5rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .subject-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.2rem;
            color: #23272b;
        }
        .subject-meta {
            font-size: 0.95rem;
            color: #555;
            margin-bottom: 0.5rem;
        }
        .subject-status {
            font-size: 0.95rem;
            color: #28a745;
            margin-bottom: 0.5rem;
        }
        .subject-instructor {
            font-size: 0.95rem;
            color: #888;
            margin-bottom: 0.5rem;
        }
        .subject-card-footer {
            padding: 0.7rem 1.5rem;
            border-top: 1px solid #eee;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f8fafc;
        }
        .subject-card-footer .bi {
            color: #ffc107;
            font-size: 1.2rem;
            cursor: pointer;
        }
        @media (max-width: 1200px) {
            .subjects-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 900px) {
            .main-content { margin-left: 0; padding: 0 0.5rem; }
            .sidebar { position: static; width: 100vw; max-width: 100vw; min-width: 0; height: auto; }
            .subjects-toolbar { padding: 1rem 0.5rem 0.5rem 0.5rem; }
            .subjects-grid {
                grid-template-columns: 1fr;
            }
        }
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
    <main class="container-fluid py-4 flex-grow-1">
        <div class="subjects-header">Subjects</div>
        <form method="GET" action="">
            <div class="subjects-toolbar d-flex align-items-center flex-wrap gap-3 mb-4">
                <input type="text" class="form-control" name="search" value="{{ $search }}" placeholder="Search your subjects">
                <select class="form-select" name="quarter" onchange="this.form.submit()">
                    <option value="" {{ request('quarter') == '' ? 'selected' : '' }}>All Quarters</option>
                    <option value="1st Quarter" {{ request('quarter') == '1st Quarter' ? 'selected' : '' }}>1st Quarter</option>
                    <option value="2nd Quarter" {{ request('quarter') == '2nd Quarter' ? 'selected' : '' }}>2nd Quarter</option>
                    <option value="3rd Quarter" {{ request('quarter') == '3rd Quarter' ? 'selected' : '' }}>3rd Quarter</option>
                    <option value="4th Quarter" {{ request('quarter') == '4th Quarter' ? 'selected' : '' }}>4th Quarter</option>
                </select>
                <button class="btn active" type="submit">Search</button>
            </div>
        </form>
        <div class="mb-3" style="font-size:1.1rem; color:#555;">{{ $subjectsCount }} results <span class="badge bg-dark ms-2">Subjects I am taking</span></div>
        @php
            $selectedQuarter = request('quarter');
            $filteredSubjects = isset($subjects) ? (
                $selectedQuarter && $selectedQuarter !== ''
                    ? $subjects->where('quarter', $selectedQuarter)
                    : $subjects
            ) : collect();
            // Group by quarter, but put missing/empty quarters under 'Unassigned Quarter'
            $groupedSubjects = $filteredSubjects->groupBy(function($subject) {
                return $subject->quarter ?: 'Unassigned Quarter';
            });
        @endphp
        @if($groupedSubjects->isEmpty() && $subjectsCount > 0)
            <div class="mb-4" style="font-size:1.15rem; font-weight:600;">All Subjects</div>
            <div class="subjects-grid">
                @foreach($filteredSubjects as $subject)
                <div class="subject-card">
                    <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=400&q=80" alt="Subject Cover">
                    <div class="subject-card-body">
                        <div class="subject-title">{!! $search ? preg_replace('/(' . preg_quote($search, '/') . ')/i', '<mark>$1</mark>', $subject->name) : $subject->name !!}</div>
                        <div class="subject-meta">{!! $search ? preg_replace('/(' . preg_quote($search, '/') . ')/i', '<mark>$1</mark>', $subject->description) : $subject->description !!}</div>
                        <div class="subject-status">Open</div>
                        <div class="subject-instructor">@if(isset($subject->instructor)){{ $subject->instructor->email }}@else No Instructor.@endif</div>
                    </div>
                    <div class="subject-card-footer">
                    </div>
                </div>
                @endforeach
            </div>
        @endif
        @forelse($groupedSubjects as $quarter => $subjects)
            <div class="mb-4" style="font-size:1.15rem; font-weight:600;">{{ $quarter }}</div>
            <div class="subjects-grid">
                @foreach($subjects as $subject)
                <div class="subject-card">
                    <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=400&q=80" alt="Subject Cover">
                    <div class="subject-card-body">
                        <div class="subject-title">{!! $search ? preg_replace('/(' . preg_quote($search, '/') . ')/i', '<mark>$1</mark>', $subject->name) : $subject->name !!}</div>
                        <div class="subject-meta">{!! $search ? preg_replace('/(' . preg_quote($search, '/') . ')/i', '<mark>$1</mark>', $subject->description) : $subject->description !!}</div>
                        <div class="subject-status">Open</div>
                        <div class="subject-instructor">@if(isset($subject->instructor)){{ $subject->instructor->email }}@else No Instructor.@endif</div>
                    </div>
                    <div class="subject-card-footer">
                    </div>
                </div>
                @endforeach
            </div>
        @empty
            <div>No subjects found.</div>
        @endforelse
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 