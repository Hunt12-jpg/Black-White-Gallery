<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Galeri Foto')</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="page-shell">
            <header class="site-header">
                <div class="container nav">
                    <a href="{{ route('home') }}" class="brand">
                        <span class="brand-mark">
                            <img src="{{ asset('images/Exalery.png') }}" alt="" class="brand-mark-image">
                        </span>
                        <span>
                            <strong>Galeri Foto</strong>
                            <small>Laravel photo app</small>
                        </span>
                    </a>

                    <nav class="nav-links" aria-label="Navigasi utama">
                        <a href="{{ route('home') }}" @class(['current' => request()->routeIs('home')])>Beranda</a>
                        <a href="{{ route('photos.index') }}" @class(['current' => request()->routeIs('photos.index')])>Galeri</a>

                        @auth
                            <a href="{{ route('dashboard') }}" @class(['current' => request()->routeIs('dashboard')])>Dashboard</a>
                            <a href="{{ route('photos.create') }}" @class(['current' => request()->routeIs('photos.create')])>Tambah Foto</a>
                        @endauth
                    </nav>

                    <div class="nav-actions">
                        @auth
                            <span class="chip">Halo, {{ auth()->user()->username }}</span>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="button button-secondary">Logout</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="button button-secondary">Login</a>
                            <a href="{{ route('register') }}" class="button">Register</a>
                        @endauth
                    </div>
                </div>
            </header>

            <main class="container page-content">
                @if (session('success'))
                    <div class="flash flash-success">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="flash flash-error">
                        <strong>Periksa kembali input kamu.</strong>
                        <ul class="error-list">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </body>
</html>
