@extends('layouts.app')

@section('title', 'Tambah Foto | Galeri Foto')

@section('content')
    <section class="auth-shell">
        <div class="auth-copy">
            <span class="eyebrow">Form tambah foto</span>
            <h1>Unggah gambar ke dalam galeri aplikasi.</h1>
            <p>File akan disimpan ke folder `public/uploads` dan datanya dicatat ke database.</p>
        </div>

        <form action="{{ route('photos.store') }}" method="POST" enctype="multipart/form-data" class="form-card card">
            @csrf

            <div class="section-heading">
                <h2>Tambah Foto</h2>
                <p>Format yang diterima: JPG, PNG, WEBP, atau GIF.</p>
            </div>

            <div class="field">
                <label for="judul_foto">Judul Foto</label>
                <input id="judul_foto" type="text" name="judul_foto" value="{{ old('judul_foto') }}" class="input" placeholder="Contoh: Pemandangan Pantai" required>
            </div>

            <div class="field">
                <label for="foto">File Gambar</label>
                <input id="foto" type="file" name="foto" class="input input-file" accept=".jpg,.jpeg,.png,.webp,.gif" required>
                <small class="help">Ukuran maksimal 2 MB.</small>
            </div>

            <button type="submit" class="button button-block">Simpan Foto</button>
        </form>
    </section>
@endsection
