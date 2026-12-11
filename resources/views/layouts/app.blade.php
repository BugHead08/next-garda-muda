<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Karang Taruna Gardenia') | Karang Taruna Gardenia</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @stack('styles')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

<header class="navbar">
    <div class="container nav-container">

        <a href="{{ url('/about') }}" class="logo">
            <i class="bi bi-people-fill"></i>
            <span>NEXT <span class="logo-highlight">GARDA MUDA GARDENIA</span></span>
        </a>

        <nav class="nav-links">
            <a href="{{ url('/about') }}"
               class="{{ request()->is('/', 'about') ? 'active' : '' }}">
                ABOUT NEXT
            </a>

            <a href="{{ url('/organisasi') }}"
               class="{{ request()->is('organisasi*') ? 'active' : '' }}">
                ACTIVITY NEXT
            </a>

            <a href="{{ url('/pendaftaran') }}"
               class="{{ request()->is('pendaftaran*') ? 'active' : '' }}">
                REGISTER
            </a>
        </nav>

    </div>
</header>

<main>
    @yield('content')
</main>

<footer class="footer">
    <div class="container">
        <p>
            &copy; {{ date('Y') }} NEXT GARDA MUDA <br> Cluster Gardenia - Perumahan Legok Permai.<br>
            Active Positive and Together.
        </p>
    </div>
</footer>

@stack('scripts')
</body>
</html>