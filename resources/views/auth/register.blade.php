@extends('layouts.app')

@section('title', 'Register | Galeri Foto')

@section('content')
    <section class="auth-shell">
        <div class="auth-copy">
            <span class="eyebrow">Halaman register</span>
            <h1>Buat akun baru untuk mulai mengunggah foto.</h1>
            <p>Isi username, email, dan password. Setelah berhasil, kamu langsung diarahkan ke dashboard.</p>
        </div>

        <form action="{{ route('register.store') }}" method="POST" class="form-card card">
            @csrf

            <div class="section-heading">
                <h2>Register</h2>
                <p>Data akun akan disimpan di database aplikasi.</p>
            </div>

            <div class="field">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" class="input" placeholder="misal: galeriputri" required>
                <small class="help">Boleh huruf, angka, strip, atau underscore.</small>
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="input" placeholder="nama@email.com" required>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" class="input" placeholder="Minimal 8 karakter" required>
            </div>

            <div class="field">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="input" placeholder="Ulangi password" required>
            </div>

            <button type="submit" class="button button-block">Buat Akun</button>

            <p class="form-note">
                Sudah punya akun?
                <a href="{{ route('login') }}">Login di sini</a>.
            </p>
        </form>
    </section>
@endsection
