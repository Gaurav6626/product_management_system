<!DOCTYPE html>
<html lang="en">
<style>
    .user-dropdown {
        position: relative;
        display: inline-block;
    }

    .user-dropdown-btn {
        background: transparent;
        border: none;
        cursor: pointer;
        font: inherit;
        color: inherit;
        padding: 8px 10px;
    }

    .user-dropdown-menu {
        display: none;
        position: absolute;
        right: 0;
        top: 100%;
        min-width: 130px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
        z-index: 999;
    }

    .user-dropdown:hover .user-dropdown-menu {
        display: block;
    }

    .user-dropdown-menu form {
        margin: 0;
    }

    .user-dropdown-menu button {
        width: 100%;
        background: transparent;
        border: none;
        padding: 10px 14px;
        text-align: left;
        cursor: pointer;
        font: inherit;
        color: #111827;
    }

    .user-dropdown-menu button:hover {
        background: #f3f4f6;
    }
</style>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>

<body>
    <nav class="topbar">
        <a href="{{ route('home') }}" class="brand">Product Management</a>

        <div class="navlinks">
            <a href="{{ route('home') }}">Products</a>

            @auth
            @if(auth()->user()->hasAnyRole(['Admin', 'Manager']))
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            @endif

            <div class="user-dropdown">
                <button type="button" class="user-dropdown-btn">
                    {{ auth()->user()->name }} ▾
                </button>

                <div class="user-dropdown-menu">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                </div>
            </div>
            @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}" class="primary-link">Register</a>
            @endauth
        </div>
    </nav>

    <main class="page">
        @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="alert danger">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>

    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>

</html>