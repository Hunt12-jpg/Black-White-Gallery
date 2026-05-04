@extends('layouts.app')

@section('title', 'Login | Galeri Foto')

@section('content')
    <section class="auth-shell">
        <div class="auth-copy">
            <span class="eyebrow">Halaman login</span>
            <h1>Masuk untuk mengelola galeri fotomu.</h1>
            <p>Gunakan email atau username yang sudah terdaftar, lalu lanjut ke dashboard untuk upload foto.</p>
        </div>

        <form action="{{ route('login.store') }}" method="POST" class="form-card card">
            @csrf

            <div class="section-heading">
                <h2>Login</h2>
                <p>Masuk dengan akun yang sudah kamu buat.</p>
            </div>

            <div class="field">
                <label for="login">Email atau Username</label>
                <input id="login" type="text" name="login" value="{{ old('login') }}" class="input" placeholder="contoh: putri atau putri@mail.com" required>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" class="input" placeholder="Minimal 8 karakter" required>
            </div>

            <button type="submit" class="button button-block">Login</button>

            <p class="form-note">
                Belum punya akun?
                <a href="{{ route('register') }}">Register di sini</a>.
            </p>
        </form>
    </section>
@endsection
