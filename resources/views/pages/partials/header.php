<?php
/** @var \Illuminate\Support\ViewErrorBag $errors */
$pageTitle = $title ?? 'Exalery';
$isOnDashboard = request()->routeIs('dashboard');
$isOnGallery = request()->routeIs('photos.index') || request()->routeIs('photos.show');
$isOnAlbums = request()->routeIs('albums.index') || request()->routeIs('albums.show');
$isOnPhotoManage = request()->routeIs('photos.manage') || request()->routeIs('photos.create') || request()->routeIs('photos.edit') || request()->routeIs('photos.delete');
$isOnAlbumManage = request()->routeIs('albums.manage') || request()->routeIs('albums.create') || request()->routeIs('albums.edit') || request()->routeIs('albums.delete');
$showCreatePhoto = auth()->check() && ! request()->routeIs('photos.create');
$showCreateAlbum = auth()->check() && ! request()->routeIs('albums.create');
$currentSection = match (true) {
    $isOnDashboard => 'Dashboard Ringkasan',
    $isOnGallery => 'Galeri Foto',
    $isOnAlbums => 'Koleksi Album',
    $isOnPhotoManage => 'Manajemen Foto',
    $isOnAlbumManage => 'Manajemen Album',
    default => 'Panel Navigasi',
};
$quickAlbumOptions = auth()->check() ? auth()->user()->albums()->latest()->get() : collect();
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#080808">
        <title><?= e($pageTitle) ?></title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;600;700;800&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
        <?= app(\Illuminate\Foundation\Vite::class)(['resources/css/app.css', 'resources/js/app.js']) ?>
    </head>
    <body>
        <div class="page-shell">
            <div class="app-layout container">
                <button
                    type="button"
                    class="sidebar-toggle"
                    data-sidebar-toggle
                    aria-controls="app-sidebar"
                    aria-expanded="false"
                >
                    <span class="sidebar-toggle-icon" aria-hidden="true"></span>
                    <span>Menu</span>
                </button>

                <div class="sidebar-overlay" data-sidebar-overlay hidden></div>

                <aside class="app-sidebar" id="app-sidebar" data-sidebar>
                    <div class="sidebar-panel sidebar-panel-primary">
                        <div class="sidebar-panel-head">
                            <div class="sidebar-mobile-head">
                                <span class="eyebrow">Navigasi</span>
                                <button type="button" class="sidebar-close" data-sidebar-close aria-label="Tutup menu">
                                    Tutup
                                </button>
                            </div>

                            <a href="<?= e(route('home')) ?>" class="brand">
                                <span class="brand-mark" aria-hidden="true">
                                    <img src="<?= e(asset('images/Exalery.png')) ?>" alt="" class="brand-mark-image">
                                </span>
                                <span>
                                    <strong>Exalery</strong>
                                    <small>Official gallery panel</small>
                                </span>
                            </a>
                        </div>

                        <div class="sidebar-panel-scroll">
                            <div class="layout-intro">
                                <span class="chip chip-ghost"><?= e($currentSection) ?></span>
                                <p>Akses menu utama dengan tampilan yang lebih ringkas.</p>
                            </div>
                            <nav class="sidebar-nav" aria-label="Navigasi utama">
                                <?php if (auth()->check()) : ?>
                                    <a href="<?= e(route('dashboard')) ?>" class="<?= $isOnDashboard ? 'current' : '' ?>">Dashboard Utama</a>
                                    <a href="<?= e(route('photos.manage')) ?>" class="<?= $isOnPhotoManage ? 'current' : '' ?>">Kelola Foto Saya</a>
                                    <a href="<?= e(route('albums.manage')) ?>" class="<?= $isOnAlbumManage ? 'current' : '' ?>">Kelola Album Saya</a>
                                <?php endif; ?>
                                <a href="<?= e(route('photos.index')) ?>" class="<?= $isOnGallery ? 'current' : '' ?>">Galeri Publik</a>
                                <a href="<?= e(route('albums.index')) ?>" class="<?= $isOnAlbums ? 'current' : '' ?>">Daftar Album</a>
                            </nav>
                            <?php if ($showCreatePhoto || $showCreateAlbum) : ?>
                                <div class="sidebar-quick-links">
                                    <?php if ($showCreatePhoto) : ?>
                                        <a href="<?= e(route('photos.create')) ?>" class="button button-block">Publikasikan Foto</a>
                                    <?php endif; ?>
                                    <?php if ($showCreateAlbum) : ?>
                                        <a href="<?= e(route('albums.create')) ?>" class="button button-secondary button-block">Buat Album Baru</a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="sidebar-panel sidebar-account">
                        <?php if (auth()->check()) : ?>
                            <div class="sidebar-account-copy">
                                <span class="chip">Akun aktif: <?= e(auth()->user()->username) ?></span>
                                <p>Kelola foto dan album dari satu panel.</p>
                            </div>
                            <form action="<?= e(route('logout')) ?>" method="POST">
                                <?= csrf_field() ?>
                                <button type="submit" class="button button-secondary button-block">Keluar dari Sesi</button>
                            </form>
                        <?php else : ?>
                            <div class="sidebar-account-copy">
                                <span class="chip">Akun tamu</span>
                                <p>Masuk untuk mempublikasikan dan mengelola koleksi pribadi.</p>
                            </div>
                            <div class="sidebar-quick-links">
                                <a href="<?= e(route('login')) ?>" class="button button-secondary button-block">Masuk</a>
                                <a href="<?= e(route('register')) ?>" class="button button-block">Daftar Akun</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </aside>

                <main class="page-main">
                    <header class="topbar">
                        <div class="topbar-brand">
                            <span class="eyebrow"><?= e($currentSection) ?></span>
                            <h1><?= e($pageTitle) ?></h1>
                        </div>

                        <div class="topbar-links">
                            <?php if (auth()->check()) : ?>
                                <a href="<?= e(route('dashboard')) ?>" class="mini-nav-link <?= $isOnDashboard ? 'current' : '' ?>">Dashboard</a>
                                <a href="<?= e(route('photos.manage')) ?>" class="mini-nav-link <?= $isOnPhotoManage ? 'current' : '' ?>">Foto Saya</a>
                                <a href="<?= e(route('albums.manage')) ?>" class="mini-nav-link <?= $isOnAlbumManage ? 'current' : '' ?>">Album Saya</a>
                            <?php endif; ?>
                            <a href="<?= e(route('photos.index')) ?>" class="mini-nav-link <?= $isOnGallery ? 'current' : '' ?>">Galeri</a>
                            <a href="<?= e(route('albums.index')) ?>" class="mini-nav-link <?= $isOnAlbums ? 'current' : '' ?>">Album</a>
                        </div>
                    </header>

                    <div class="page-content">
                <?php if (session('success')) : ?>
                    <div class="flash flash-success"><?= e(session('success')) ?></div>
                <?php endif; ?>

                <?php if ($errors->any()) : ?>
                    <div class="flash flash-error">
                        <strong>Periksa kembali input kamu.</strong>
                        <ul class="error-list">
                            <?php foreach ($errors->all() as $error) : ?>
                                <li><?= e($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <script>
                    (() => {
                        const sidebar = document.querySelector('[data-sidebar]');
                        const toggle = document.querySelector('[data-sidebar-toggle]');
                        const closeButton = document.querySelector('[data-sidebar-close]');
                        const overlay = document.querySelector('[data-sidebar-overlay]');

                        if (!sidebar || !toggle || !overlay) {
                            return;
                        }

                        const syncSidebarState = (isOpen) => {
                            sidebar.classList.toggle('is-open', isOpen);
                            overlay.hidden = !isOpen;
                            document.body.classList.toggle('sidebar-open', isOpen);
                            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                        };

                        const shouldUseOverlay = () => window.innerWidth <= 1080;

                        toggle.addEventListener('click', () => {
                            if (!shouldUseOverlay()) {
                                return;
                            }

                            syncSidebarState(!sidebar.classList.contains('is-open'));
                        });

                        closeButton?.addEventListener('click', () => syncSidebarState(false));
                        overlay.addEventListener('click', () => syncSidebarState(false));

                        window.addEventListener('resize', () => {
                            if (!shouldUseOverlay()) {
                                syncSidebarState(false);
                            }
                        });

                        document.addEventListener('keydown', (event) => {
                            if (event.key === 'Escape') {
                                syncSidebarState(false);
                            }
                        });
                    })();
                </script>
