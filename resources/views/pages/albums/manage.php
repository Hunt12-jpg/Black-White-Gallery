<?php $title = 'Kelola Album | Galeri Foto'; ?>
<?php include resource_path('views/pages/partials/header.php'); ?>

<section class="section-block">
    <div class="section-heading split-heading">
        <div>
            <span class="eyebrow">Manajemen album</span>
            <h1>Atur semua album milikmu dengan lebih rapi.</h1>
            <p>Buka album, edit informasi, lalu gunakan sebagai tempat untuk mengelompokkan foto.</p>
        </div>
        <a href="<?= e(route('albums.create')) ?>" class="button">Buat Album Baru</a>
    </div>

    <?php if ($albums->isEmpty()) : ?>
        <div class="empty-state card">
            <h3>Belum ada album untuk dikelola</h3>
            <p>Buat album pertama agar koleksi fotomu bisa tersusun berdasarkan tema atau momen.</p>
            <a href="<?= e(route('albums.create')) ?>" class="button">Buat Album</a>
        </div>
    <?php else : ?>
        <div class="album-grid">
            <?php foreach ($albums as $album) : ?>
                <article class="album-card card">
                    <a href="<?= e(route('albums.show', $album)) ?>" class="album-cover-link">
                        <?php if ($album->latestPhoto) : ?>
                            <img src="<?= e($album->latestPhoto->url) ?>" alt="<?= e($album->nama_album) ?>" class="album-cover-image">
                        <?php else : ?>
                            <div class="album-cover-empty">
                                <img src="<?= e(asset('images/Exalery.png')) ?>" alt="" class="empty-logo-image" aria-hidden="true">
                                <span>Belum ada foto</span>
                            </div>
                        <?php endif; ?>
                    </a>

                    <div class="album-card-body">
                        <div class="album-card-head">
                            <span class="chip"><?= e($album->photos_count) ?> foto</span>
                            <span class="album-count"><?= e($album->created_at->format('d M Y')) ?></span>
                        </div>

                        <div class="album-copy">
                            <h3><?= e($album->nama_album) ?></h3>
                            <p><?= e($album->deskripsi ?: 'Album ini siap dipakai untuk mengelompokkan koleksi fotomu.') ?></p>
                        </div>

                        <div class="owner-actions">
                            <a href="<?= e(route('albums.show', $album)) ?>" class="text-link">Buka Album</a>
                            <a href="<?= e(route('albums.edit', $album)) ?>" class="text-link">Edit Album</a>
                            <a href="<?= e(route('albums.delete', $album)) ?>" class="text-link text-link-danger">Hapus Album</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php include resource_path('views/pages/partials/footer.php'); ?>
