<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Welcome - Senior Highschool Enrollment System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url("{{ asset('img/login-bg.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            color: #fff;
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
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
        .container {
            display: flex;
            max-width: 1100px;
            width: 90%;
            margin: auto;
            background: rgba(0, 0, 0, 0.65);
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
            overflow: hidden;
            min-height: 500px;
        }
        .left-panel {
            flex: 1.2;
            padding: 3rem 3rem 3rem 4rem;
            background: transparent;
            color: #fff;
        }
        .left-panel h1 {
            font-size: 2.5rem;
            margin-bottom: 0.2rem;
            font-weight: bold;
            color: #fff;
        }
        .left-panel h1 .highlight {
            color: #ffc107;
        }
        .left-panel h2 {
            font-weight: normal;
            color: #ddd;
            margin-top: 0;
            margin-bottom: 2rem;
            font-size: 1.2rem;
        }
        .left-panel p {
            font-size: 0.95rem;
            line-height: 1.5;
            margin-bottom: 1.5rem;
            color: #eee;
        }
        .left-panel p strong {
            color: #ffc107;
        }
        .left-panel p a {
            color: #ffc107;
            text-decoration: none;
            font-weight: bold;
        }
        .left-panel p a:hover {
            text-decoration: underline;
        }
        .right-panel {
            flex: 0.8;
            background: transparent;
            padding: 3rem 3rem;
            box-shadow: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .logo {
            width: 240px;
            margin-bottom: 1.5rem;
        }
        .portal-title {
            font-size: 1.8rem;
            font-weight: bold;
            color: #ffc107;
            margin-bottom: 0.5rem;
            text-align: center;
        }
        .campus-name {
            font-size: 1.2rem;
            color: #ddd;
            margin-bottom: 2rem;
            text-align: center;
        }
        form {
            width: 100%;
            max-width: 320px;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 0.8rem 1rem;
            margin-bottom: 1rem;
            border: 1px solid #555;
            border-radius: 5px;
            font-size: 1rem;
            box-sizing: border-box;
            background-color: rgba(255, 255, 255, 0.1);
            color: #fff;
        }
        input::placeholder {
            color: #ccc;
        }
        button.login-btn {
            width: 100%;
            background-color: #ffc107;
            color: #333;
            padding: 0.9rem;
            font-size: 1.1rem;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 1rem;
            transition: background-color 0.3s ease;
        }
        button.login-btn:hover {
            background-color: #e0a800;
            color: #222;
        }
        .forgot-password {
            font-size: 0.85rem;
            color: #eee;
            text-align: center;
            margin-top: 0.5rem;
        }
        .forgot-password a {
            color: #ffc107;
            text-decoration: none;
            font-weight: bold;
        }
        .forgot-password a:hover {
            text-decoration: underline;
        }
        .create-password {
            display: inline-block;
            background-color: #ffc107;
            color: #333;
            padding: 0.2rem 0.5rem;
            font-size: 0.75rem;
            border-radius: 3px;
            margin-left: 0.3rem;
            text-decoration: none;
        }
        .create-password:hover {
            background-color: #e0a800;
            color: #222;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="left-panel">
            <h1>Welcome to <span class="highlight">NextGen</span></h1>
            <h2>We strive to do better.</h2>
            <p><strong>The DepEd Vision -- <a href="https://www.deped.gov.ph/about-deped/vision-mission-core-values-and-mandate/">click here</a></strong><br />
                We dream of Filipinos, who passionately love their country, and whose values and competencies, enable them to realize their full potential, and contribute meaningfully to building the nation. As a learner-centered public institution, the Department of Education, continuously improves itself, to better serve its stakeholders.<p>
            <strong>The DepEd Mission -- <a href="https://www.deped.gov.ph/about-deped/vision-mission-core-values-and-mandate/">click here</a></strong><br />
                To protect and promote the right of every Filipino to quality, equitable, culture-based, and complete basic education where: Students learn in a child-friendly, gender-sensitive, safe, and motivating environment. Teachers facilitate learning and constantly nurture every learner. Administrators and staff, as stewards of the institution, ensure an enabling and supportive environment for effective learning to happen. Family, community, and other stakeholders are actively engaged and share responsibility for developing life-long learners.</p>
            <p><strong>Our Core Values <a href="https://www.deped.gov.ph/about-deped/vision-mission-core-values-and-mandate/">Click Here</a></strong><br />
                Maka-Diyos, Maka-tao, Makakalikasan, Makabansa</p>
            <p><strong>Register -- <a href="http://127.0.0.1:8000/register">Click Here</a></strong><br />
                If you want to register press "Click Here" to register.</p>
        </div>
        <div class="right-panel">
            <img src="{{ asset('img/school-logo.png') }}" alt="School Logo" class="logo" />
            <div class="portal-title">Student Portal</div>
            <div class="campus-name">Main Campus</div>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                @if(session('error'))
                    <div style="background-color: rgba(220, 53, 69, 0.1); border: 1px solid #dc3545; color: #dc3545; padding: 0.75rem; border-radius: 5px; margin-bottom: 1rem; font-size: 0.9rem;">
                        {{ session('error') }}
                    </div>
                @endif
                
                @if($errors->any())
                    <div style="background-color: rgba(220, 53, 69, 0.1); border: 1px solid #dc3545; color: #dc3545; padding: 0.75rem; border-radius: 5px; margin-bottom: 1rem; font-size: 0.9rem;">
                        <ul style="margin: 0; padding-left: 1rem;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <input type="text" name="email" placeholder="Email" required />
                <input type="password" name="password" placeholder="Password" required />
                <button type="submit" class="login-btn">Login</button>
            </form>
            <div class="forgot-password">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">
                        Forgot Your Password?
                    </a>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
