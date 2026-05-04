<?php $title = 'Hapus Album | Galeri Foto'; ?>
<?php include resource_path('views/pages/partials/header.php'); ?>

<section class="editor-shell">
    <div class="section-block">
        <div class="section-heading">
            <span class="eyebrow">Konfirmasi hapus</span>
            <h1>Yakin ingin menghapus album ini?</h1>
            <p>Album akan dihapus. Foto yang ada di dalamnya tetap tersimpan, tetapi tidak lagi terhubung ke album ini.</p>
        </div>

        <?php if ($album->latestPhoto) : ?>
            <div class="photo-stage card">
                <img src="<?= e($album->latestPhoto->url) ?>" alt="<?= e($album->nama_album) ?>" class="detail-photo-image">
            </div>
        <?php else : ?>
            <div class="empty-state card">
                <img src="<?= e(asset('images/Exalery.png')) ?>" alt="" class="empty-logo-image" aria-hidden="true">
                <h3>Album belum memiliki cover</h3>
                <p>Belum ada foto di album ini, tetapi album tetap bisa dihapus.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="form-card card">
        <div class="section-heading">
            <h2><?= e($album->nama_album) ?></h2>
            <p>Total foto di album ini: <?= e($album->photos_count) ?> item.</p>
        </div>

        <div class="danger-box">
            <strong>Perhatian</strong>
            <p>Nama album dan deskripsinya akan hilang. Foto-foto yang ada hanya akan menjadi foto tanpa album.</p>
        </div>

        <div class="form-actions">
            <form action="<?= e(route('albums.destroy', $album)) ?>" method="POST" class="inline-form">
                <?= csrf_field() ?>
                <?= method_field('DELETE') ?>
                <button type="submit" class="button button-danger button-block">Ya, Hapus Album</button>
            </form>
            <a href="<?= e(route('albums.manage')) ?>" class="button button-secondary button-block">Batal</a>
        </div>
    </div>
</section>

<?php include resource_path('views/pages/partials/footer.php'); ?>
