

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff;
            color: #222;
            margin: 0;
            padding: 0;
            transition: background 0.2s, color 0.2s;
        }
        .center {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .btn {
            display: inline-block;
            margin: 0 8px;
            padding: 8px 20px;
            border-radius: 4px;
            border: none;
            background: #6366f1;
            color: #fff;
            text-decoration: none;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn:hover {
            background: #4338ca;
        }
        .toggle-btn {
            margin-top: 24px;
            padding: 6px 16px;
            background: #e5e7eb;
            color: #222;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-size: 15px;
        }
        .dark-mode {
            background: #18181b;
            color: #f3f4f6;
        }
        .toggle-btn.dark {
            background: #222;
            color: #f3f4f6;
        }
    </style>
</head>
<body>
    <div class="center">
        <h1>Talbo-NoteZone</h1>
        <div style="margin-top:30px;">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn">Register</a>
                    @endif
                @endauth
            @endif
        </div>
                <!-- Dark mode toggle removed as requested -->
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const btn = document.getElementById('toggleMode');
                const body = document.body;
                // Load mode from localStorage
                if (localStorage.getItem('mode') === 'dark') {
                    body.classList.add('dark-mode');
                    btn.classList.add('dark');
                    btn.textContent = 'Switch to Light Mode';
                }
                btn.onclick = function() {
                    body.classList.toggle('dark-mode');
                    btn.classList.toggle('dark');
                    if (body.classList.contains('dark-mode')) {
                        btn.textContent = 'Switch to Light Mode';
                        localStorage.setItem('mode', 'dark');
                    } else {
                        btn.textContent = 'Switch to Dark Mode';
                        localStorage.setItem('mode', 'light');
                    }
                };
            });
        </script>
</body>
</html>