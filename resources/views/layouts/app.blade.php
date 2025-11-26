<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Stacked Styles -->
        @stack('styles')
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
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                @yield('content')
            </main>

            <nav>
                @auth
                <div style="float:right; margin-right: 20px;">
                    <div style="display:inline-block; position:relative;">
                        <button onclick="document.getElementById('notif-dropdown').classList.toggle('show')" style="background:none; border:none; cursor:pointer;">
                            🔔
                            @if(auth()->user()->unreadNotifications->count())
                                <span style="color:red; font-weight:bold;">({{ auth()->user()->unreadNotifications->count() }})</span>
                            @endif
                        </button>
                        <div id="notif-dropdown" style="display:none; position:absolute; right:0; background:white; border:1px solid #ccc; min-width:250px; z-index:1000;">
                            <ul style="list-style:none; margin:0; padding:10px; max-height:300px; overflow-y:auto;">
                                @forelse(auth()->user()->unreadNotifications as $notification)
                                    <li style="padding:5px 0; border-bottom:1px solid #eee;">
                                        {{ $notification->data['message'] ?? 'Notification' }}
                                        @if(isset($notification->data['enrollment_id']))
                                            <a href="{{ route('enrollments.show', $notification->data['enrollment_id']) }}">View</a>
                                        @endif
                                        <form action="{{ route('notifications.read', $notification->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" style="background:none; border:none; color:blue; cursor:pointer;">Mark as read</button>
                                        </form>
                                    </li>
                                @empty
                                    <li>No new notifications.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
                <script>
                    document.addEventListener('click', function(event) {
                        var dropdown = document.getElementById('notif-dropdown');
                        if (!event.target.closest('button') && dropdown.classList.contains('show')) {
                            dropdown.classList.remove('show');
                        }
                    });
                </script>
                <style>
                    #notif-dropdown.show { display: block !important; }
                </style>
                @endauth
            </nav>
        </div>

        <!-- Stacked Scripts -->
        @stack('scripts')
    </body>
</html>
