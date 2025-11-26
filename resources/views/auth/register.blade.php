<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Register - Senior Highschool Enrollment System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url("{{ asset('img/login-bg.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            color: #fff;
            margin: 0;
            padding: 2rem;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: -1;
        }
        .register-container {
            background: rgba(0, 0, 0, 0.65);
            border-radius: 10px;
            padding: 2rem 3rem;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
            position: relative;
            z-index: 2;
        }
        h1 {
            color: #ffc107;
            font-weight: bold;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        .form-label {
            font-weight: bold;
            color: #fff;
            margin-bottom: 0.3rem;
        }
        .form-control {
            background-color: rgba(255, 255, 255, 0.1);
            color: #fff;
            border: 1px solid #555;
            border-radius: 5px;
            padding: 0.8rem 1rem;
            font-size: 1rem;
        }
        .form-control::placeholder {
            color: #a0aec0;
        }
        .btn-register {
            width: 100%;
            background-color: #ffc107;
            color: #333;
            padding: 0.9rem;
            font-size: 1.1rem;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .btn-register:hover {
            background-color: #e0a800;
            color: #222;
        }
        .login-link {
            margin-top: 1rem;
            text-align: center;
        }
        .login-link a {
            color: #ffc107;
            text-decoration: none;
            font-weight: bold;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
        .error-message {
            color: #ff6b6b;
            font-size: 0.875rem;
            margin-top: 0.25rem;
            margin-bottom: 1rem;
        }
        .checkbox-group {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        .form-check-input {
            width: 1.5em;
            height: 1.5em;
            margin-top: 0;
            background-color: rgba(255, 255, 255, 0.1);
            border-color: #888;
        }
        .form-check-label {
            color: #fff;
            font-weight: normal;
            margin-left: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <h1>Register</h1>
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input id="name" type="text" class="form-control" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Your full name" />
                @error('name')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="you@gmail.com" />
                @error('email')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input id="password" type="password" class="form-control" name="password" required autocomplete="new-password" placeholder="Enter password" />
                @error('password')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input id="password_confirmation" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm password" />
                @error('password_confirmation')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">User Type</label>
                <div class="checkbox-group">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="student" name="user_type[]" value="student" {{ is_array(old('user_type')) && in_array('student', old('user_type')) ? 'checked' : '' }}>
                        <label class="form-check-label" for="student">Student</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="instructor" name="user_type[]" value="instructor" {{ is_array(old('user_type')) && in_array('instructor', old('user_type')) ? 'checked' : '' }}>
                        <label class="form-check-label" for="instructor">Instructor</label>
                    </div>
                </div>
                @error('user_type')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3" id="track-group">
                <label for="track_id" class="form-label">Academic Track</label>
                <select class="form-control" id="track_id" name="track_id">
                    <option value="">Select Track</option>
                    @foreach($tracks as $track)
                        <option value="{{ $track->id }}">{{ $track->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3" id="strand-group" style="display:none;">
                <label for="strand_id" class="form-label">Strand</label>
                <select class="form-control" id="strand_id" name="strand_id">
                    <option value="">Select Strand</option>
                    @foreach($strands as $strand)
                        <option value="{{ $strand->id }}" data-track="{{ $strand->track_id }}">{{ $strand->name }}</option>
                    @endforeach
                </select>
                @error('strand_id')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-register">Register</button>
        </form>
        <div class="login-link">
            <a href="{{ route('login') }}">Already registered? Login here</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        function toggleTrackField() {
            const student = document.getElementById('student');
            const instructor = document.getElementById('instructor');
            const trackGroup = document.getElementById('track-group');
            const trackSelect = document.getElementById('track_id');
            const strandGroup = document.getElementById('strand-group');
            const strandSelect = document.getElementById('strand_id');
            if (student.checked) {
                trackGroup.style.display = '';
                trackSelect.required = true;
                strandGroup.style.display = '';
                strandSelect.required = true;
            } else {
                trackGroup.style.display = 'none';
                trackSelect.required = false;
                trackSelect.value = '';
                strandGroup.style.display = 'none';
                strandSelect.required = false;
                strandSelect.value = '';
            }
        }
        function filterStrandsByTrack() {
            const trackSelect = document.getElementById('track_id');
            const strandSelect = document.getElementById('strand_id');
            const selectedTrack = trackSelect.value;
            Array.from(strandSelect.options).forEach(option => {
                if (!option.value) return option.style.display = '';
                option.style.display = option.getAttribute('data-track') === selectedTrack ? '' : 'none';
            });
            // Reset strand selection if not matching
            if (strandSelect.selectedOptions.length && strandSelect.selectedOptions[0].style.display === 'none') {
                strandSelect.value = '';
            }
        }
        document.getElementById('student').addEventListener('change', toggleTrackField);
        document.getElementById('instructor').addEventListener('change', toggleTrackField);
        document.getElementById('track_id').addEventListener('change', filterStrandsByTrack);
        // Initial call on page load
        toggleTrackField();
        filterStrandsByTrack();
    </script>
</body>
</html>