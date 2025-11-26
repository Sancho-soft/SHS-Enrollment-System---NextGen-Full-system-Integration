<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile</title>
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
        }
        .profile-card-wide {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.10);
            max-width: 1400px;
            margin: 40px auto;
            padding: 0;
            display: flex;
            flex-direction: row;
            overflow: hidden;
        }
        .profile-card-left {
            background: #23272b;
            color: #fff;
            min-width: 360px;
            max-width: 440px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 80px 40px;
        }
        .profile-avatar {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #fff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .profile-name {
            font-size: 1.8rem;
            font-weight: 700;
            margin-top: 1.5rem;
        }
        .profile-role {
            color: #ffc107;
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
        }
        .profile-card-right {
            flex: 1;
            padding: 80px 80px 64px 80px;
            background: #fff;
        }
        .profile-section {
            margin-bottom: 2rem;
        }
        @media (max-width: 1400px) {
            .profile-card-wide { max-width: 98vw; }
            .profile-card-right { padding: 48px 24px 24px 24px; }
            .profile-card-left { padding: 48px 16px; }
        }
        @media (max-width: 900px) {
            .profile-card-wide { flex-direction: column; }
            .profile-card-left, .profile-card-right { max-width: 100%; min-width: 0; }
            .main-content { margin-left: 0; }
            .sidebar { position: static; width: 100vw; max-width: 100vw; min-width: 0; height: auto; }
        }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="sidebar-header">SHS Portal</div>
    <div class="sidebar-nav">
        <a href="{{ route('profile.edit') }}" class="nav-link{{ request()->routeIs('profile.edit') ? ' active' : '' }}">
            <i class="bi bi-person-circle"></i> Student Profile 
        </a>
        <a href="{{ route('student.dashboard') }}" class="nav-link{{ request()->routeIs('student.dashboard') ? ' active' : '' }}">
            <i class="bi bi-speedometer2"></i> Student Dashboard
        </a>
        <a href="{{ route('student.subjects') }}" class="nav-link{{ request()->routeIs('student.subjects') ? ' active' : '' }}">
            <i class="bi bi-journal-bookmark"></i> Subjects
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
    <main class="container-fluid d-flex align-items-center justify-content-center flex-grow-1">
        <div class="profile-card-wide">
            <div class="profile-card-left text-center">
                <img src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : 'https://via.placeholder.com/120' }}" alt="avatar" class="profile-avatar mb-3">
                <div class="profile-name">{{ auth()->user()->name }}</div>
                <div class="profile-role">
                    @if(auth()->user()->is_admin)
                        Administrator
                    @elseif(auth()->user()->is_instructor)
                        Instructor
                    @else
                        Student
                    @endif
                </div>
            </div>
            <div class="profile-card-right">
                <div class="card mb-4 profile-section">
                    <div class="card-body">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>
                <div class="card mb-4 profile-section">
                    <div class="card-body">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
                <div class="card mb-4 profile-section">
                    <div class="card-body">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
