@extends('layouts.app')

@section('title', 'Dashboard | Galeri Foto')

@section('content')
    <section class="section-block">
        <div class="section-heading">
            <span class="eyebrow">Dashboard / Beranda</span>
            <h1>Kelola aktivitas galeri milikmu.</h1>
            <p>Pantau jumlah foto, unggah baru, dan lihat koleksi yang sudah kamu simpan.</p>
        </div>

        <div class="stats-grid">
            <article class="stat-card">
                <strong>{{ $totalUserPhotos }}</strong>
                <span>Foto saya</span>
            </article>
            <article class="stat-card">
                <strong>{{ $totalGalleryPhotos }}</strong>
                <span>Total galeri</span>
            </article>
            <article class="stat-card">
                <strong>{{ $latestUploadAt ? \Illuminate\Support\Carbon::parse($latestUploadAt)->format('d M Y') : 'Belum ada' }}</strong>
                <span>Upload terakhir</span>
            </article>
        </div>

        <div class="cta-strip card">
            <div>
                <h2>Siap menambahkan foto baru?</h2>
                <p>Buka form upload lalu simpan gambarmu ke galeri.</p>
            </div>
            <a href="{{ route('photos.create') }}" class="button">Tambah Foto</a>
        </div>
    </section>

    <section class="section-block">
        <div class="section-heading">
            <span class="eyebrow">Koleksi saya</span>
            <h2>Foto terbaru milikmu</h2>
        </div>

        @if ($myPhotos->isEmpty())
            <div class="empty-state card">
                <h3>Kamu belum mengunggah foto</h3>
                <p>Gunakan tombol tambah foto untuk memulai mengisi galeri.</p>
                <a href="{{ route('photos.create') }}" class="button">Upload Foto Pertama</a>
            </div>
        @else
            <div class="photo-grid">
                @foreach ($myPhotos as $photo)
                    <article class="photo-card card">
                        <img src="{{ $photo->url }}" alt="{{ $photo->judul_foto }}" class="photo-image">
                        <div class="photo-body">
                            <div class="photo-meta">
                                <span class="chip">Milik saya</span>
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
