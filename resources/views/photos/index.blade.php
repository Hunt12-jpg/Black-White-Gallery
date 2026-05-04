@extends('layouts.app')

@section('title', 'Galeri | Galeri Foto')

@section('content')
    <section class="section-block">
        <div class="section-heading split-heading">
            <div>
                <span class="eyebrow">Halaman galeri</span>
                <h1>Kumpulan foto dari semua user.</h1>
                <p>Tampilan grid dibuat sederhana agar mudah dipahami dan dinilai.</p>
            </div>

            @auth
                <a href="{{ route('photos.create') }}" class="button">Tambah Foto</a>
            @endauth
        </div>

        @if ($photos->isEmpty())
            <div class="empty-state card">
                <h3>Galeri masih kosong</h3>
                <p>Belum ada foto yang diunggah ke aplikasi ini.</p>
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

                            @auth
                                @if ($photo->user_id === auth()->id())
                                    <form action="{{ route('photos.destroy', $photo) }}" method="POST" class="photo-actions">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="link-button">Hapus Foto</button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
