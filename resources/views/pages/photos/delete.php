<?php $title = 'Hapus Foto | Galeri Foto'; ?>
<?php include resource_path('views/pages/partials/header.php'); ?>

<section class="editor-shell">
    <div class="section-block">
        <div class="section-heading">
            <span class="eyebrow">Konfirmasi hapus</span>
            <h1>Yakin ingin menghapus foto ini?</h1>
            <p>Tindakan ini akan menghapus file foto, like, dan komentar yang terhubung pada unggahan ini.</p>
        </div>

        <div class="photo-stage card">
            <img src="<?= e($photo->url) ?>" alt="<?= e($photo->judul_foto) ?>" class="detail-photo-image">
        </div>
    </div>

    <div class="form-card card">
        <div class="section-heading">
            <h2><?= e($photo->judul_foto) ?></h2>
            <p>
                Album: <?= e($photo->album?->nama_album ?? 'Tanpa album') ?>.
                Like: <?= e($photo->likes_count) ?>.
                Komentar: <?= e($photo->comments_count) ?>.
            </p>
        </div>

        <div class="danger-box">
            <strong>Perhatian</strong>
            <p>Setelah dihapus, data unggahan ini tidak bisa dikembalikan lagi.</p>
        </div>

        <div class="form-actions">
            <form action="<?= e(route('photos.destroy', $photo)) ?>" method="POST" class="inline-form">
                <?= csrf_field() ?>
                <?= method_field('DELETE') ?>
                <button type="submit" class="button button-danger button-block">Ya, Hapus Foto</button>
            </form>
            <a href="<?= e(route('photos.manage')) ?>" class="button button-secondary button-block">Batal</a>
        </div>
    </div>
</section>

<?php include resource_path('views/pages/partials/footer.php'); ?>
