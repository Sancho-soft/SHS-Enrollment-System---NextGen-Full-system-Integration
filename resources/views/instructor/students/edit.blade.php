<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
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
        .main-content { margin-left: 250px; padding: 1.5rem 0 1.5rem 0; width: 100%; min-height: 100vh; background: #f8fafc; display: flex; flex-direction: column; align-items: center; }
        .instructor-content-card { background: #fff; border-radius: 18px; box-shadow: 0 4px 24px rgba(0,0,0,0.10); padding: 2rem 2rem 1.5rem 2rem; width: 100%; max-width: 700px; min-height: 50vh; margin-bottom: 1.5rem; }
        .instructor-title { font-size: 2.1rem; font-weight: 800; color: #23272b; margin-bottom: 1.5rem; letter-spacing: 1px; }
        @media (max-width: 900px) { .main-content { margin-left: 0; padding: 0.5rem; } .sidebar { position: static; width: 100vw; max-width: 100vw; min-width: 0; height: auto; } .instructor-content-card { padding: 1rem 0.5rem; } }
    </style>
</head>
<body class="bg-light">
    <div class="sidebar">
        <div class="sidebar-header">Instructor Portal</div>
        <div class="sidebar-nav">
            <a href="{{ route('instructor.dashboard') }}" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="{{ route('instructor.students.index') }}" class="nav-link active"><i class="bi bi-people"></i> Manage Students</a>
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
            <div class="instructor-title">Edit Student</div>
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('instructor.students.update', $student) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="first_name" class="form-label">First Name</label>
                    <input type="text" name="first_name" id="first_name" class="form-control" value="{{ $student->first_name }}" required>
                </div>
                <div class="mb-3">
                    <label for="last_name" class="form-label">Last Name</label>
                    <input type="text" name="last_name" id="last_name" class="form-control" value="{{ $student->last_name }}" required>
                </div>
                <div class="mb-3">
                    <label for="middle_name" class="form-label">Middle Name</label>
                    <input type="text" class="form-control" id="middle_name" name="middle_name" value="{{ old('middle_name', $student->middle_name) }}">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ $student->email }}" required>
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $student->phone) }}">
                </div>
                <div class="mb-3">
                    <label for="birthdate" class="form-label">Birthdate</label>
                    <input type="date" class="form-control" id="birthdate" name="birthdate" value="{{ old('birthdate', $student->birthdate) }}">
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" class="form-control" id="address" name="address" value="{{ old('address', $student->address) }}">
                </div>
                <button type="submit" class="btn btn-primary">Update Student</button>
                <a href="{{ route('instructor.students.index') }}" class="btn btn-secondary ms-2">Cancel</a>
            </form>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 