<?php
$albumCardClass = $albumCardClass ?? '';
$albumPhotoCount = $album->photos_count ?? $album->photos()->count();
$albumDescription = $album->deskripsi ?: 'Album ini menjadi tempat untuk mengelompokkan foto agar koleksi lebih teratur.';
?>
<article class="album-card card <?= e($albumCardClass) ?>">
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
            <span class="chip"><?= e($album->user->username) ?></span>
            <span class="album-count"><?= e($albumPhotoCount) ?> foto</span>
        </div>

        <div class="album-copy">
            <h3><?= e($album->nama_album) ?></h3>
            <p><?= e($albumDescription) ?></p>
        </div>

        <a href="<?= e(route('albums.show', $album)) ?>" class="text-link">Buka Album</a>
    </div>
</article>
