<?php $title = $album->nama_album.' | Album'; ?>
<?php include resource_path('views/pages/partials/header.php'); ?>

<section class="album-hero">
    <div class="section-block album-hero-main">
        <div class="section-heading">
            <span class="eyebrow">Album pilihan</span>
            <h1><?= e($album->nama_album) ?></h1>
            <p>
                Dibuat oleh <?= e($album->user->username) ?>.
                <?= e($album->deskripsi ?: 'Album ini dipakai untuk menyatukan foto dalam satu nuansa visual.') ?>
            </p>
        </div>

        <div class="album-toolbar">
            <span class="chip album-stat-chip"><?= e($photos->count()) ?> foto dalam album</span>
            <a href="<?= e(route('photos.index', ['album' => $album->slug])) ?>" class="button button-secondary">Buka sebagai filter galeri</a>
            <?php if (auth()->id() === $album->user_id) : ?>
                <a href="<?= e(route('albums.edit', $album)) ?>" class="button button-secondary">Edit Album</a>
                <a href="<?= e(route('albums.delete', $album)) ?>" class="button button-secondary">Hapus Album</a>
            <?php endif; ?>
        </div>
    </div>

    <aside class="section-block album-side-panel">
        <div class="section-heading">
            <span class="eyebrow">Album lain</span>
            <h2>Koleksi terkait</h2>
        </div>
        <div class="album-stack">
            <?php foreach ($albums as $album) : ?>
                <?php include resource_path('views/pages/partials/album-card.php'); ?>
            <?php endforeach; ?>
        </div>
    </aside>
</section>

<?php if ($photos->isEmpty()) : ?>
    <section class="section-block">
        <div class="empty-state card">
            <h3>Album ini belum berisi foto</h3>
            <p>Tambahkan foto baru dan pilih album ini saat proses upload.</p>
            <?php if (auth()->check()) : ?>
                <a href="<?= e(route('photos.create')) ?>" class="button">Tambah Foto</a>
            <?php endif; ?>
        </div>
    </section>
<?php else : ?>
    <section class="section-block">
        <div class="section-heading split-heading">
            <div>
                <span class="eyebrow">Isi album</span>
                <h2>Susunan foto dengan ukuran yang tetap harmonis</h2>
            </div>
            <span class="chip"><?= e($photos->count()) ?> item</span>
        </div>

        <div class="masonry-grid">
            <?php foreach ($photos as $photo) : ?>
                <?php
                $cardMode = 'default';
                $showQuickComment = true;
                $showDeleteAction = true;
                include resource_path('views/pages/partials/photo-card.php');
                ?>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php include resource_path('views/pages/partials/footer.php'); ?>
