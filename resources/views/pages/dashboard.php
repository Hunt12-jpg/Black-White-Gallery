<?php $title = 'Dashboard | Galeri Foto'; ?>
<?php include resource_path('views/pages/partials/header.php'); ?>

<section class="section-block dashboard-hero">
    <div class="section-heading split-heading">
        <div>
            <span class="eyebrow">Dashboard kreator</span>
            <h1>Kelola galeri dengan lebih ringkas.</h1>
            <p>Lihat unggahan pribadi, koleksi publik, dan interaksi terbaru dalam satu dashboard yang lebih compact.</p>
        </div>

        <div class="hero-actions">
            <a href="<?= e(route('photos.create')) ?>" class="button">Tambah Foto</a>
            <a href="<?= e(route('albums.create')) ?>" class="button button-secondary">Buat Album</a>
            <a href="<?= e(route('photos.manage')) ?>" class="button button-secondary">Kelola Foto</a>
            <a href="<?= e(route('albums.manage')) ?>" class="button button-secondary">Kelola Album</a>
        </div>
    </div>

    <div class="stats-grid stats-grid-four">
        <article class="stat-card">
            <strong><?= e($totalUserPhotos) ?></strong>
            <span>Foto saya</span>
        </article>
        <article class="stat-card">
            <strong><?= e($totalUserAlbums) ?></strong>
            <span>Album saya</span>
        </article>
        <article class="stat-card">
            <strong><?= e($totalReceivedLikes) ?></strong>
            <span>Like diterima</span>
        </article>
        <article class="stat-card">
            <strong><?= e($totalReceivedComments) ?></strong>
            <span>Komentar masuk</span>
        </article>
    </div>

    <div class="dashboard-callout card">
        <div>
            <h2>Aktivitas terakhir</h2>
            <p>
                Upload terakhir:
                <strong><?= e($latestUploadAt ? \Illuminate\Support\Carbon::parse($latestUploadAt)->format('d M Y') : 'Belum ada unggahan') ?></strong>.
                Total foto publik: <?= e($totalGalleryPhotos) ?>.
            </p>
        </div>
        <a href="<?= e(route('photos.index')) ?>" class="text-link">Lihat galeri publik</a>
    </div>
</section>

<section class="dashboard-layout">
    <div class="section-block">
        <div class="section-heading split-heading">
            <div>
                <span class="eyebrow">Koleksi terbaru</span>
                <h2>Foto terbaru milikmu</h2>
            </div>
            <a href="<?= e(route('photos.manage')) ?>" class="text-link">Lihat semua foto</a>
        </div>

        <?php if ($myPhotos->isEmpty()) : ?>
            <div class="empty-state card">
                <h3>Kamu belum mengunggah foto</h3>
                <p>Mulai isi koleksi dengan menambahkan foto ke album yang kamu buat.</p>
                <a href="<?= e(route('photos.create')) ?>" class="button">Unggah Foto</a>
            </div>
        <?php else : ?>
            <div class="masonry-grid masonry-grid-two">
                <?php foreach ($myPhotos as $photo) : ?>
                    <?php
                    $cardMode = 'default';
                    $showQuickComment = false;
                    $showDeleteAction = true;
                    include resource_path('views/pages/partials/photo-card.php');
                    ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="dashboard-side-stack">
        <section class="section-block">
            <div class="section-heading split-heading">
                <div>
                    <span class="eyebrow">Album saya</span>
                    <h2>Album terbaru</h2>
                </div>
                <a href="<?= e(route('albums.manage')) ?>" class="text-link">Lihat semua album</a>
            </div>

            <?php if ($myAlbums->isEmpty()) : ?>
                <div class="empty-state card">
                    <h3>Belum ada album pribadi</h3>
                    <p>Buat album dulu agar foto bisa tersusun berdasarkan tema yang kamu inginkan.</p>
                    <a href="<?= e(route('albums.create')) ?>" class="button button-secondary">Buat Album</a>
                </div>
            <?php else : ?>
                <div class="album-stack">
                    <?php foreach ($myAlbums as $album) : ?>
                        <?php include resource_path('views/pages/partials/album-card.php'); ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="section-block">
            <div class="section-heading">
                <span class="eyebrow">Interaksi terbaru</span>
                <h2>Komentar yang masuk</h2>
            </div>

            <?php if ($recentComments->isEmpty()) : ?>
                <div class="empty-state card">
                    <h3>Belum ada komentar</h3>
                    <p>Ketika pengunjung mulai memberi komentar, aktivitasnya akan tampil di sini.</p>
                </div>
            <?php else : ?>
                <div class="comment-feed">
                    <?php foreach ($recentComments as $comment) : ?>
                        <article class="comment-feed-item card">
                            <div class="photo-meta">
                                <span class="chip"><?= e($comment->user->username) ?></span>
                                <span><?= e($comment->created_at->format('d M Y')) ?></span>
                            </div>
                            <strong><?= e($comment->photo->judul_foto) ?></strong>
                            <p><?= e($comment->isi_komentar) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</section>

<section class="dashboard-layout">
    <div class="section-block">
        <div class="section-heading split-heading">
            <div>
                <span class="eyebrow">Foto user lain</span>
                <h2>Jelajahi karya komunitas</h2>
                <p>Bagian ini menampilkan unggahan terbaru dari user lain agar dashboard tetap terasa hidup.</p>
            </div>
            <a href="<?= e(route('photos.index')) ?>" class="text-link">Buka semua foto publik</a>
        </div>

        <?php if ($communityPhotos->isEmpty()) : ?>
            <div class="empty-state card">
                <h3>Belum ada foto dari user lain</h3>
                <p>Saat user lain mulai mengunggah, preview fotonya akan muncul di sini.</p>
            </div>
        <?php else : ?>
            <div class="masonry-grid masonry-grid-two">
                <?php foreach ($communityPhotos as $photo) : ?>
                    <?php
                    $cardMode = 'compact';
                    $showQuickComment = false;
                    $showDeleteAction = false;
                    include resource_path('views/pages/partials/photo-card.php');
                    ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="dashboard-side-stack">
        <section class="section-block">
            <div class="section-heading split-heading">
                <div>
                    <span class="eyebrow">Album user lain</span>
                    <h2>Koleksi komunitas</h2>
                </div>
                <a href="<?= e(route('albums.index')) ?>" class="text-link">Lihat semua album</a>
            </div>

            <?php if ($communityAlbums->isEmpty()) : ?>
                <div class="empty-state card">
                    <h3>Belum ada album komunitas</h3>
                    <p>Album milik user lain akan tampil di sini untuk memudahkan eksplorasi.</p>
                </div>
            <?php else : ?>
                <div class="album-stack">
                    <?php foreach ($communityAlbums as $album) : ?>
                        <?php include resource_path('views/pages/partials/album-card.php'); ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</section>

<section class="section-block">
    <div class="section-heading split-heading">
        <div>
            <span class="eyebrow">Album publik terbaru</span>
            <h2>Album publik terbaru</h2>
        </div>
        <a href="<?= e(route('albums.index')) ?>" class="button button-secondary">Jelajahi Album</a>
    </div>

    <div class="album-grid compact-album-grid">
        <?php foreach ($recentAlbums as $album) : ?>
            <?php include resource_path('views/pages/partials/album-card.php'); ?>
        <?php endforeach; ?>
    </div>
</section>

<?php include resource_path('views/pages/partials/footer.php'); ?>
