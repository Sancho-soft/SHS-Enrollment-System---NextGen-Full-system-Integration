<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Dashboard')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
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
            padding: 1.5rem 1.5rem 1rem 1.5rem;
            font-size: 1.5rem;
            font-weight: 800;
            color: #ffc107;
            letter-spacing: 1px;
            border-bottom: 1px solid #343a40;
            transition: background 0.2s;
            cursor: pointer;
        }
        .sidebar .sidebar-header:hover {
            background: #181b1f;
        }
        .sidebar-nav {
            flex: 1;
            padding: 1.5rem 0.5rem 1.5rem 0.5rem;
        }
        .sidebar-nav .nav-link {
            color: #fff;
            font-size: 1.08rem;
            padding: 0.85rem 2rem;
            display: flex;
            align-items: center;
            border-left: 4px solid transparent;
            border-radius: 0 20px 20px 0;
            margin-bottom: 0.5rem;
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
            padding: 1.2rem 2rem 1.5rem 2rem;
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
            padding: 1.5rem 0 1.5rem 0;
            width: 100%;
            min-height: 100vh;
            background: #f8fafc;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .admin-content-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.10);
            padding: 1.5rem 1.5rem 1.5rem 1.5rem;
            width: 100%;
            max-width: 1500px;
            min-height: 70vh;
            margin-bottom: 1.5rem;
        }
        .admin-title {
            font-size: 2.1rem;
            font-weight: 800;
            color: #23272b;
            margin-bottom: 1.5rem;
            letter-spacing: 1px;
        }
        @media (max-width: 900px) {
            .main-content { margin-left: 0; padding: 0.5rem; }
            .sidebar { position: static; width: 100vw; max-width: 100vw; min-width: 0; height: auto; }
            .admin-content-card { padding: 1rem 0.5rem; }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-light">
    <div class="sidebar">
        <div class="sidebar-header">Admin Portal</div>
        <div class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}" class="nav-link{{ request()->routeIs('admin.dashboard') ? ' active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('admin.users.pending') }}" class="nav-link{{ request()->routeIs('admin.users.pending') ? ' active' : '' }}">
                <i class="bi bi-person-plus"></i> Pending Users
            </a>
            <a href="{{ route('admin.manage-users') }}" class="nav-link{{ request()->routeIs('admin.manage-users') ? ' active' : '' }}">
                <i class="bi bi-people"></i> Manage Users
            </a>
            <a href="{{ route('admin.manage-tracks') }}" class="nav-link{{ request()->routeIs('admin.manage-tracks') ? ' active' : '' }}">
                <i class="bi bi-diagram-3"></i> Manage Tracks
            </a>
            {{-- <li>
                <a href="{{ route('admin.manage-archives') }}" class="nav-link ...">Manage Archives</a>
            </li> --}}
            <a href="{{ route('admin.manage-strands') }}" class="nav-link{{ request()->routeIs('admin.manage-strands') ? ' active' : '' }}">
                <i class="bi bi-collection"></i> Manage Strands
            </a>
            <a href="{{ route('admin.manage-requirements') }}" class="nav-link{{ request()->routeIs('admin.manage-requirements') ? ' active' : '' }}">
                <i class="bi bi-file-earmark-text"></i> Manage Requirements
            </a>
            <a href="{{ route('admin.manage-subjects') }}" class="nav-link{{ request()->routeIs('admin.manage-subjects') ? ' active' : '' }}">
                <i class="bi bi-journal-bookmark"></i> Manage Subjects
            </a>
            <a href="{{ route('admin.approve-grades') }}" class="nav-link{{ request()->routeIs('admin.approve-grades') ? ' active' : '' }}">
                <i class="bi bi-clipboard-check"></i> Approve Grades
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
        <main class="admin-content-card">
            <div class="admin-title">@yield('title', 'Admin Dashboard')</div>
            @yield('content')
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html> 