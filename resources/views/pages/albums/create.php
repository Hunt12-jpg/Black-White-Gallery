<?php $title = 'Buat Album | Galeri Foto'; ?>
<?php include resource_path('views/pages/partials/header.php'); ?>

<section class="editor-shell">
    <div class="section-block">
        <div class="section-heading">
            <span class="eyebrow">Album baru</span>
            <h1>Buat album baru.</h1>
            <p>Susun foto dalam koleksi yang lebih fokus.</p>
        </div>

        <div class="feature-list">
            <div class="mini-card">
                <strong>Tema yang jelas</strong>
                <p>Nama yang jelas membuat album mudah dicari.</p>
            </div>
            <div class="mini-card">
                <strong>Tampil di galeri</strong>
                <p>Album bisa dipakai sebagai filter di galeri.</p>
            </div>
        </div>
    </div>

    <form action="<?= e(route('albums.store')) ?>" method="POST" class="form-card card">
        <?= csrf_field() ?>

        <div class="section-heading">
            <h2>Informasi album</h2>
            <p>Isi nama dan deskripsi singkat.</p>
        </div>

        <div class="field">
            <label for="nama_album">Nama Album</label>
            <input id="nama_album" type="text" name="nama_album" value="<?= e(old('nama_album')) ?>" class="input" placeholder="Contoh: City Luxe Collection" required>
        </div>

        <div class="field">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" class="input textarea" rows="5" placeholder="Jelaskan isi album secara singkat agar konteks koleksinya lebih kuat"><?= e(old('deskripsi')) ?></textarea>
        </div>

        <button type="submit" class="button button-block">Simpan Album</button>
    </form>
</section>

<?php include resource_path('views/pages/partials/footer.php'); ?>
