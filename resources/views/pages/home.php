<?php $title = 'Beranda | Galeri Foto'; ?>
<?php include resource_path('views/pages/partials/header.php'); ?>

<section class="hero hero-home">
    <div class="hero-copy">
        <span class="eyebrow">Visual Platform</span>
        <h1>Galeri foto yang bersih, cepat, dan fokus.</h1>
        <p>Simpan foto, atur album, lalu lihat interaksi dalam satu tempat.</p>

        <div class="hero-actions">
            <a href="<?= e(route('photos.index')) ?>" class="button">Jelajahi Galeri</a>
            <a href="<?= e(route('albums.index')) ?>" class="button button-secondary">Lihat Album</a>
        </div>

        <div class="hero-stats">
            <article class="hero-stat">
                <strong><?= e($totalPhotos) ?></strong>
                <span>Total foto</span>
            </article>
            <article class="hero-stat">
                <strong><?= e($totalAlbums) ?></strong>
                <span>Total album</span>
            </article>
            <article class="hero-stat">
                <strong><?= e($totalLikes) ?></strong>
                <span>Total suka</span>
            </article>
            <article class="hero-stat">
                <strong><?= e($totalComments) ?></strong>
                <span>Total komentar</span>
            </article>
        </div>
    </div>

    <div class="hero-panel card">
        <div class="section-heading">
            <span class="eyebrow">Sorotan terbaru</span>
            <h2>Foto terbaru</h2>
            <p>Unggahan publik paling baru tampil di sini.</p>
        </div>

        <?php if ($latestPhoto) : ?>
            <div class="spotlight-card">
                <img src="<?= e($latestPhoto->url) ?>" alt="<?= e($latestPhoto->judul_foto) ?>" class="spotlight-image">
                <div class="spotlight-copy">
                    <span class="chip">Upload terbaru</span>
                    <h3><?= e($latestPhoto->judul_foto) ?></h3>
                    <p>Diunggah pada <?= e($latestPhoto->tanggal_upload->format('d M Y')) ?>.</p>
                    <a href="<?= e(route('photos.show', $latestPhoto)) ?>" class="text-link">Lihat detail foto</a>
                </div>
            </div>
        <?php else : ?>
            <div class="empty-state card">
                <h3>Galeri belum terisi</h3>
                <p>Buat album dan unggah foto pertama untuk memulai koleksi visualmu.</p>
                <?php if (auth()->check()) : ?>
                    <a href="<?= e(route('photos.create')) ?>" class="button">Unggah Foto</a>
                <?php else : ?>
                    <a href="<?= e(route('register')) ?>" class="button">Mulai Sekarang</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="section-block">
    <div class="section-heading split-heading">
        <div>
            <span class="eyebrow">Album koleksi</span>
            <h2>Album yang rapi</h2>
            <p>Kelompokkan foto sesuai tema atau momen.</p>
        </div>

        <a href="<?= e(route('albums.index')) ?>" class="button button-secondary">Semua Album</a>
    </div>

    <?php if ($albums->isEmpty()) : ?>
        <div class="empty-state card">
            <h3>Belum ada album</h3>
            <p>Tambahkan album untuk memisahkan koleksi berdasarkan tema, acara, atau suasana.</p>
            <?php if (auth()->check()) : ?>
                <a href="<?= e(route('albums.create')) ?>" class="button">Buat Album</a>
            <?php endif; ?>
        </div>
    <?php else : ?>
        <div class="album-grid">
            <?php foreach ($albums as $album) : ?>
                <?php include resource_path('views/pages/partials/album-card.php'); ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="section-block">
    <div class="section-heading split-heading">
        <div>
            <span class="eyebrow">Feed pilihan</span>
            <h2>Feed yang adaptif</h2>
            <p>Layout tetap rapi untuk foto portrait, landscape, maupun square.</p>
        </div>

        <a href="<?= e(route('photos.index')) ?>" class="button">Buka Feed Galeri</a>
    </div>

    <?php if ($featuredPhotos->isEmpty()) : ?>
        <div class="empty-state card">
            <h3>Belum ada foto unggulan</h3>
            <p>Foto yang diunggah akan langsung muncul di halaman beranda sebagai preview koleksi.</p>
        </div>
    <?php else : ?>
        <div class="masonry-grid">
            <?php foreach ($featuredPhotos as $photo) : ?>
                <?php
                $cardMode = 'compact';
                $showQuickComment = false;
                $showDeleteAction = false;
                include resource_path('views/pages/partials/photo-card.php');
                ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php include resource_path('views/pages/partials/footer.php'); ?>
