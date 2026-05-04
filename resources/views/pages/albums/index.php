<?php $title = 'Album | Galeri Foto'; ?>
<?php include resource_path('views/pages/partials/header.php'); ?>

<section class="section-block">
    <div class="section-heading split-heading">
        <div>
            <span class="eyebrow">Album koleksi</span>
            <h1>Album untuk setiap koleksi.</h1>
            <p>Jelajahi foto berdasarkan tema, momen, atau suasana.</p>
        </div>

        <?php if (auth()->check()) : ?>
            <a href="<?= e(route('albums.create')) ?>" class="button">Buat Album Baru</a>
        <?php endif; ?>
    </div>

    <?php if ($albums->isEmpty()) : ?>
        <div class="empty-state card">
            <h3>Belum ada album tersedia</h3>
            <p>Mulai dengan membuat album pertama untuk mengelompokkan foto berdasarkan cerita atau suasana.</p>
        </div>
    <?php else : ?>
        <div class="album-grid">
            <?php foreach ($albums as $album) : ?>
                <?php include resource_path('views/pages/partials/album-card.php'); ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php include resource_path('views/pages/partials/footer.php'); ?>
