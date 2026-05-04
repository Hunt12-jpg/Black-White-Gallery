<?php $title = 'Galeri | Galeri Foto'; ?>
<?php include resource_path('views/pages/partials/header.php'); ?>

<section class="gallery-shell">
    <aside class="gallery-sidebar section-block">
        <div class="section-heading">
            <span class="eyebrow">Galeri fleksibel</span>
            <h1>Feed foto dengan album, like, dan komentar.</h1>
            <p>
                Pilih album untuk memfilter koleksi atau lihat semua foto dalam satu feed yang rapi.
            </p>
        </div>

        <div class="filter-panel">
            <a href="<?= e(route('photos.index')) ?>" class="filter-pill <?= $selectedAlbum ? '' : 'is-active' ?>">Semua foto</a>
            <?php foreach ($albums as $album) : ?>
                <a
                    href="<?= e(route('photos.index', ['album' => $album->slug])) ?>"
                    class="filter-pill <?= $selectedAlbum && $selectedAlbum->is($album) ? 'is-active' : '' ?>"
                >
                    <?= e($album->nama_album) ?>
                    <span><?= e($album->photos_count) ?></span>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if (auth()->check()) : ?>
            <div class="sidebar-actions">
                <a href="<?= e(route('photos.create')) ?>" class="button button-block">Tambah Foto</a>
                <a href="<?= e(route('albums.create')) ?>" class="button button-secondary button-block">Buat Album</a>
            </div>
        <?php endif; ?>
    </aside>

    <div class="gallery-main">
        <section class="section-block">
            <div class="section-heading split-heading">
                <div>
                    <span class="eyebrow"><?= $selectedAlbum ? 'Album aktif' : 'Feed publik' ?></span>
                    <h2><?= e($selectedAlbum?->nama_album ?? 'Semua koleksi foto') ?></h2>
                    <p>
                        <?= e($selectedAlbum?->deskripsi ?? 'Unggahan terbaru ditampilkan di sini dengan info album, like, dan komentar.') ?>
                    </p>
                </div>
                <span class="chip"><?= e($photos->count()) ?> foto</span>
            </div>
        </section>

        <?php if ($photos->isEmpty()) : ?>
            <section class="section-block">
                <div class="empty-state card">
                    <h3>Belum ada foto untuk ditampilkan</h3>
                    <p>Gunakan album lain atau tambahkan unggahan baru untuk mengisi feed galeri.</p>
                    <?php if (auth()->check()) : ?>
                        <a href="<?= e(route('photos.create')) ?>" class="button">Unggah Foto</a>
                    <?php endif; ?>
                </div>
            </section>
        <?php else : ?>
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
        <?php endif; ?>
    </div>
</section>

<?php include resource_path('views/pages/partials/footer.php'); ?>
