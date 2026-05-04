<?php $title = 'Kelola Foto | Galeri Foto'; ?>
<?php include resource_path('views/pages/partials/header.php'); ?>

<section class="section-block">
    <div class="section-heading split-heading">
        <div>
            <span class="eyebrow">Manajemen foto</span>
            <h1>Semua foto milikmu dalam satu halaman.</h1>
            <p>Edit detail foto, ganti album, atau hapus foto yang sudah tidak diperlukan.</p>
        </div>
        <a href="<?= e(route('photos.create')) ?>" class="button">Tambah Foto Baru</a>
    </div>

    <?php if ($photos->isEmpty()) : ?>
        <div class="empty-state card">
            <h3>Belum ada foto untuk dikelola</h3>
            <p>Unggah foto pertama agar halaman manajemen ini mulai terisi.</p>
            <a href="<?= e(route('photos.create')) ?>" class="button">Unggah Foto</a>
        </div>
    <?php else : ?>
        <div class="masonry-grid masonry-grid-two">
            <?php foreach ($photos as $photo) : ?>
                <?php
                $cardMode = 'default';
                $showQuickComment = false;
                $showDeleteAction = true;
                include resource_path('views/pages/partials/photo-card.php');
                ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php include resource_path('views/pages/partials/footer.php'); ?>
