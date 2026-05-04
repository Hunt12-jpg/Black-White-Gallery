<?php $title = 'Register | Galeri Foto'; ?>
<?php include resource_path('views/pages/partials/header.php'); ?>

<section class="auth-shell">
    <div class="auth-copy">
        <span class="eyebrow">Register</span>
        <h1>Buat akun baru.</h1>
        <p>Isi data singkat untuk mulai mengunggah foto.</p>
    </div>

    <form action="<?= e(route('register.store')) ?>" method="POST" class="form-card card">
        <?= csrf_field() ?>

        <div class="section-heading">
            <h2>Register</h2>
            <p>Akun baru akan langsung aktif setelah dibuat.</p>
        </div>

        <div class="field">
            <label for="username">Username</label>
            <input id="username" type="text" name="username" value="<?= e(old('username')) ?>" class="input" placeholder="Buat username unik untuk akun galeri kamu" required>
            <small class="help">Boleh huruf, angka, strip, atau underscore.</small>
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="<?= e(old('email')) ?>" class="input" placeholder="Gunakan email aktif yang mudah diingat" required>
        </div>

        <div class="field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" class="input" placeholder="Buat password minimal 8 karakter" required>
        </div>

        <div class="field">
            <label for="password_confirmation">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="input" placeholder="Ketik ulang password yang sama" required>
        </div>

        <button type="submit" class="button button-block">Buat Akun Baru</button>

        <p class="form-note">
            Sudah punya akun?
            <a href="<?= e(route('login')) ?>">Login di sini</a>.
        </p>
    </form>
</section>

<?php include resource_path('views/pages/partials/footer.php'); ?>
