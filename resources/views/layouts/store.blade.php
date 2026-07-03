<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel Parfum') — Toko Parfum Elegan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/store.css') }}">
    <style>
        .store-alert-success {
            position: fixed;
            top: 90px;
            right: 20px;
            background: rgba(20, 18, 16, 0.95);
            border: 1px solid var(--gold);
            color: var(--cream);
            padding: 16px 24px;
            border-radius: var(--radius);
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            font-size: 0.9rem;
            animation: slideIn 0.3s ease forwards;
        }
        .store-alert-success button {
            background: none;
            border: none;
            color: var(--gold);
            font-size: 1.2rem;
            cursor: pointer;
            line-height: 1;
        }
        @keyframes slideIn {
            from { transform: translateX(120%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    </style>
    @stack('styles')
</head>
<body class="store">

@if(session('success'))
    <div class="store-alert-success" id="store-alert">
        <span>{{ session('success') }}</span>
        <button onclick="document.getElementById('store-alert').remove()">&times;</button>
    </div>
@endif

<nav class="nav">
    <div class="container nav-inner">
        <a href="{{ route('home') }}" class="brand">Laravel <span>Parfum</span></a>
        <ul class="nav-links">
            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a></li>
            <li><a href="{{ route('shop.index') }}" class="{{ request()->routeIs('shop.*') ? 'active' : '' }}">Katalog</a></li>
            @auth
                <li><a href="{{ route('admin.dashboard') }}" class="nav-admin">Admin Panel</a></li>
                <li>
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="color: var(--gold); border: 1px solid var(--border); padding: 8px 16px; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.14em; cursor: pointer;">Logout</a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </li>
            @else
                <li><a href="{{ route('login') }}" class="nav-admin">Login</a></li>
            @endauth
        </ul>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="footer">
    <div class="container">
        <span class="brand">Laravel <span>Parfum</span></span>
        <p>&copy; {{ date('Y') }} Laravel Parfum. Koleksi fragrance premium untuk setiap momen.</p>
    </div>
</footer>

@stack('scripts')
</body>
</html>
