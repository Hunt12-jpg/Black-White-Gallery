@extends('layouts.app')

@section('title', 'Beranda | Galeri Foto')

@section('content')
    <section class="hero">
        <div class="hero-copy">
            <span class="eyebrow">Konsep aplikasi</span>
            <h1>Satu tempat sederhana untuk login, unggah foto, dan melihat galeri.</h1>
            <p>
                Aplikasi ini disusun sesuai kebutuhan tugas: autentikasi user, manajemen foto, halaman galeri,
                dan form upload yang mudah dipahami.
            </p>
            <div class="hero-actions">
                <a href="{{ route('photos.index') }}" class="button">Lihat Galeri</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="button button-secondary">Buka Dashboard</a>
                @else
                    <a href="{{ route('register') }}" class="button button-secondary">Buat Akun</a>
                @endauth
            </div>
        </div>

        <div class="hero-panel card">
            <div class="section-heading">
                <span class="eyebrow">Ringkasan</span>
                <h2>Fitur utama aplikasi</h2>
            </div>

            <div class="stats-grid">
                <article class="stat-card">
                    <strong>{{ $totalPhotos }}</strong>
                    <span>Total foto</span>
                </article>
                <article class="stat-card">
                    <strong>{{ $totalUsers }}</strong>
                    <span>Total user</span>
                </article>
                <article class="stat-card">
                    <strong>{{ $latestPhoto?->tanggal_upload?->format('d M Y') ?? 'Belum ada' }}</strong>
                    <span>Upload terbaru</span>
                </article>
            </div>

            <div class="feature-list">
                <div class="mini-card">
                    <strong>Login, register, logout</strong>
                    <p>Autentikasi session Laravel dengan alur yang sederhana.</p>
                </div>
                <div class="mini-card">
                    <strong>Tambah dan hapus foto</strong>
                    <p>Upload gambar ke folder `public/uploads` dan hapus file milik sendiri.</p>
                </div>
                <div class="mini-card">
                    <strong>Galeri rapi</strong>
                    <p>Tampilan grid untuk melihat foto, pemilik, dan tanggal upload.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-block">
        <div class="section-heading">
            <span class="eyebrow">Preview galeri</span>
            <h2>Foto terbaru</h2>
        </div>

        @if ($photos->isEmpty())
            <div class="empty-state card">
                <h3>Belum ada foto di galeri</h3>
                <p>Mulai dengan membuat akun lalu unggah foto pertamamu.</p>
                @guest
                    <a href="{{ route('register') }}" class="button">Register Sekarang</a>
                @else
                    <a href="{{ route('photos.create') }}" class="button">Tambah Foto</a>
                @endguest
            </div>
        @else
            <div class="photo-grid">
                @foreach ($photos as $photo)
                    <article class="photo-card card">
                        <img src="{{ $photo->url }}" alt="{{ $photo->judul_foto }}" class="photo-image">
                        <div class="photo-body">
                            <div class="photo-meta">
                                <span class="chip">{{ $photo->user->username }}</span>
                                <span>{{ $photo->tanggal_upload->format('d M Y') }}</span>
                            </div>
                            <h3>{{ $photo->judul_foto }}</h3>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
