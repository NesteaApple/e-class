<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Record System</title>
    @livewireStyles
    <style>
        body { margin: 0; font-family: sans-serif; display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: #2c3e50; color: white; padding: 20px; flex-shrink: 0; }
        .main-content { flex-grow: 1; background: #f4f7f6; padding: 20px; }
        .sidebar h2 { font-size: 1.2rem; margin-bottom: 30px; border-bottom: 1px solid #555; padding-bottom: 10px; }
        .nav-links { list-style: none; padding: 0; }
        .nav-links li { margin: 15px 0; }
        .nav-links a { color: #ecf0f1; text-decoration: none; font-size: 14px; }
        .nav-links a:hover { color: #3498db; }
        .logout-btn { background: none; border: none; color: #e74c3c; cursor: pointer; padding: 0; font-size: 14px; }
    </style>
</head>
<body>

    <aside class="sidebar">
        <h2>Class Record</h2>
        <ul class="nav-links">
            <li><a href="{{ route('dashboard') }}">📊 Dashboard</a></li>
            <li>
                <strong>Class List</strong>
                <ul style="list-style: none; padding-left: 15px; margin-top: 5px;">
                    <li><a href="#">• Section A</a></li>
                    <li><a href="#">• Section B</a></li>
                </ul>
            </li>
            <li>
                <strong>Students</strong>
                <ul style="list-style: none; padding-left: 15px; margin-top: 5px;">
                    <li><a href="#">• Student Profiles</a></li>
                    <li><a href="#">• Attendance</a></li>
                </ul>
            </li>
            <li><a href="#">📝 Grading</a></li>
            <li><a href="#">⚙️ Settings</a></li>
            <li style="margin-top: 30px;">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </li>
        </ul>
    </aside>

    <main class="main-content">
        @yield('content')
    </main>

    @livewireScripts
</body>
</html>
