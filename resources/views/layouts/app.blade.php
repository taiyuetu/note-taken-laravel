<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Note Taken' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    <div class="page-shell">
        <div class="page-glow page-glow-a"></div>
        <div class="page-glow page-glow-b"></div>

        <header class="site-header">
            <div class="container header-inner">
                <a href="{{ route('dashboard') }}" class="brand-mark">
                    <span class="brand-dot"></span>
                    <span>
                        <strong>Note Taken</strong>
                        <small>Focused writing workspace</small>
                    </span>
                </a>

                <nav class="site-nav" aria-label="Primary navigation">
                    @auth
                        <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
                        <a href="{{ route('categories.index') }}" class="nav-link">Categories</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link nav-button">Logout</button>
                        </form>
                    @endauth

                    @guest
                        <a href="{{ route('login') }}" class="nav-link">Login</a>
                        <a href="{{ route('register') }}" class="nav-link nav-link-accent">Register</a>
                    @endguest

                    <button type="button" class="theme-toggle" data-theme-toggle aria-label="Toggle color theme">
                        <span class="theme-toggle-label" data-theme-label>Dark mode</span>
                    </button>
                </nav>
            </div>
        </header>

        <main class="container page-content">
            @if(session('status'))
                <div class="flash" role="status">{{ session('status') }}</div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
