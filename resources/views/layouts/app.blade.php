<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'PLposts')</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
        html, body {
            background-color: #222;
            margin: 0;
            padding: 0;
            font-family: 'Roboto', Arial, sans-serif;
            color: #fff;
            min-height: 100vh;
        }

        header {
            background-color: #333;
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.6);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .site {
            font-size: 24px;
            font-weight: bold;
            color: #fff;
            text-decoration: none;
            letter-spacing: 1px;
        }

        .site:hover {
            opacity: 0.9;
        }

        .nav {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .nav a {
            color: #ccc;
            text-decoration: none;
            font-weight: 500;
            padding: 8px 15px;
            border-radius: 6px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .nav a:hover {
            color: #fff;
            background-color: #2a2a2a;
        }

        .nav .active {
            color: #fff;
            background-color: #444;
        }

        main {
            background-color: #222;
            padding: 30px 5%;
            min-height: calc(100vh - 150px);
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
            text-align: center;
        }

        .alert-success {
            background-color: #2a4a2a;
            color: #88ff88;
            border: 1px solid #3a6a3a;
        }

        .alert-info {
            background-color: #2a3a4a;
            color: #88aaff;
            border: 1px solid #3a5a6a;
        }

        .alert-error {
            background-color: #4a2a2a;
            color: #ff8888;
            border: 1px solid #6a3a3a;
        }

        .btn {
            display: inline-block;
            padding: 10px 25px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            font-size: 15px;
            letter-spacing: 0.5px;
        }

        .btn-primary {
            background-color: #555;
            color: #fff;
        }

        .btn-primary:hover {
            background-color: #4a4a4a;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
        }

        .btn-secondary {
            background-color: #444;
            color: #ccc;
        }

        .btn-secondary:hover {
            background-color: #3a3a3a;
            color: #fff;
        }

        .btn-danger {
            background-color: #6a2a2a;
            color: #fff;
        }

        .btn-danger:hover {
            background-color: #5a2525;
        }

        .btn-warning {
            background-color: #6a5a2a;
            color: #fff;
        }

        .btn-warning:hover {
            background-color: #5a4a25;
        }

        a {
            color: #666;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        a:hover {
            color: #888;
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            header {
                flex-direction: column;
                padding: 15px 3%;
                gap: 15px;
            }

            .nav {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
            }

            .nav a {
                padding: 6px 12px;
                font-size: 14px;
            }

            main {
                padding: 20px 3%;
            }
        }
    </style>
</head>
<body>
    <header>
        <a href="{{ url('/') }}" class="site">PLposts</a>

        <div class="nav">
            <a href="{{ route('post.index') }}">Статьи</a>

            @auth
                <a href="{{ route('post.create') }}">Написать статью</a>

                <div class="dropdown">
                    <a href="#" class="dropdown-toggle" onclick="toggleDropdown(event)">
                        {{ Auth::user()->name }}
                    </a>
                    <div class="dropdown-menu" id="userMenu">
                        <a href="{{ route('post.admin') }}">Админка</a>
                        <a href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Выйти
                        </a>
                    </div>
                </div>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            @else
                <a href="{{ route('login') }}">Войти</a>
            @endauth
        </div>
    </header>

    <main>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('info'))
            <div class="alert alert-info">{{ session('info') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <script>
        function toggleDropdown(event) {
            event.preventDefault();
            const menu = document.getElementById('userMenu');
            if (menu) {
                menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
            }
        }

        document.addEventListener('click', function(event) {
            const menu = document.getElementById('userMenu');
            if (menu && menu.style.display === 'block') {
                const dropdownToggle = event.target.closest('.dropdown-toggle');
                if (!dropdownToggle) {
                    menu.style.display = 'none';
                }
            }
        });
    </script>
</body>
</html>
