<?php $title = 'Login | Galeri Foto'; ?>
<?php include resource_path('views/pages/partials/header.php'); ?>

<section class="auth-shell">
    <div class="auth-copy">
        <span class="eyebrow">Login</span>
        <h1>Masuk ke Exalery.</h1>
        <p>Gunakan email atau username untuk melanjutkan.</p>
    </div>

    <form action="<?= e(route('login.store')) ?>" method="POST" class="form-card card">
        <?= csrf_field() ?>

        <div class="section-heading">
            <h2>Login</h2>
            <p>Masuk dengan akun yang sudah ada.</p>
        </div>

        <div class="field">
            <label for="login">Email atau Username</label>
            <input id="login" type="text" name="login" value="<?= e(old('login')) ?>" class="input" placeholder="Masukkan email atau username yang terdaftar" required>
            <small class="help">Contoh: azzura.gallery atau azzura@mail.com.</small>
        </div>

        <div class="field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" class="input" placeholder="Masukkan password akun kamu" required>
        </div>

        <button type="submit" class="button button-block">Masuk Sekarang</button>

        <p class="form-note">
            Belum punya akun?
            <a href="<?= e(route('register')) ?>">Register di sini</a>.
        </p>
    </form>
</section>

<?php include resource_path('views/pages/partials/footer.php'); ?>
