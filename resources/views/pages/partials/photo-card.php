<?php
$cardMode = $cardMode ?? 'default';
$commentsLabel = $photo->comments_count.' komentar';
$likesLabel = $photo->likes_count.' suka';
$isLiked = auth()->check() ? $photo->isLikedBy(auth()->user()) : false;
$isOwner = auth()->id() === $photo->user_id;
?>
<article class="photo-card card masonry-item photo-card-<?= e($cardMode) ?>">
    <?php if ($isOwner) : ?>
        <details class="photo-shortcut-menu">
            <summary class="photo-shortcut-trigger" aria-label="Aksi foto">
                <span></span>
                <span></span>
                <span></span>
            </summary>
            <div class="photo-shortcut-panel">
                <?php if ($quickAlbumOptions->isNotEmpty()) : ?>
                    <form action="<?= e(route('photos.album.update', $photo)) ?>" method="POST" class="photo-shortcut-form">
                        <?= csrf_field() ?>
                        <label for="shortcut-album-<?= e($photo->id) ?>" class="photo-shortcut-label">Album</label>
                        <select id="shortcut-album-<?= e($photo->id) ?>" name="album_id" class="photo-shortcut-select">
                            <option value="">Tanpa album</option>
                            <?php foreach ($quickAlbumOptions as $albumOption) : ?>
                                <option value="<?= e($albumOption->id) ?>" <?= (string) $photo->album_id === (string) $albumOption->id ? 'selected' : '' ?>>
                                    <?= e($albumOption->nama_album) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="photo-shortcut-submit">Simpan Album</button>
                    </form>
                <?php endif; ?>
                <a href="<?= e(route('photos.edit', $photo)) ?>" class="photo-shortcut-link">Edit</a>
                <a href="<?= e(route('photos.delete', $photo)) ?>" class="photo-shortcut-link photo-shortcut-link-danger">Hapus</a>
            </div>
        </details>
    <?php endif; ?>

    <a href="<?= e(route('photos.show', $photo)) ?>" class="photo-image-link">
        <img src="<?= e($photo->url) ?>" alt="<?= e($photo->judul_foto) ?>" class="photo-image photo-image-fluid">
    </a>

    <div class="photo-body">
        <div class="photo-copy">
            <h3>
                <a href="<?= e(route('photos.show', $photo)) ?>" class="photo-title-link">
                    <?= e($photo->judul_foto) ?>
                </a>
            </h3>
            <p class="photo-subtext">
                <span><?= e($photo->user->username) ?></span>
                <span class="dot-separator"></span>
                <span><?= e($photo->tanggal_upload->format('d M Y')) ?></span>
            </p>
        </div>

        <div class="photo-icon-bar" aria-label="Interaksi foto">
            <?php if (auth()->check()) : ?>
                <form action="<?= e(route('photos.like', $photo)) ?>" method="POST" class="inline-form">
                    <?= csrf_field() ?>
                    <button
                        type="submit"
                        class="icon-button <?= $isLiked ? 'is-active' : '' ?>"
                        aria-label="<?= $isLiked ? 'Batalkan suka' : 'Sukai foto' ?>"
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true" class="icon-button-symbol">
                            <path d="M12 20.4 4.9 13.7a4.8 4.8 0 0 1 6.8-6.8L12 7.2l.3-.3a4.8 4.8 0 1 1 6.8 6.8L12 20.4Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                        </svg>
                        <span class="icon-button-count"><?= e($likesLabel) ?></span>
                    </button>
                </form>
            <?php else : ?>
                <a href="<?= e(route('login')) ?>" class="icon-button" aria-label="Masuk untuk menyukai foto">
                    <svg viewBox="0 0 24 24" aria-hidden="true" class="icon-button-symbol">
                        <path d="M12 20.4 4.9 13.7a4.8 4.8 0 0 1 6.8-6.8L12 7.2l.3-.3a4.8 4.8 0 1 1 6.8 6.8L12 20.4Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                    </svg>
                    <span class="icon-button-count"><?= e($likesLabel) ?></span>
                </a>
            <?php endif; ?>

            <a href="<?= e(route('photos.show', $photo)) ?>#comments" class="icon-button" aria-label="Lihat komentar">
                <svg viewBox="0 0 24 24" aria-hidden="true" class="icon-button-symbol">
                    <path d="M7 18.2h5.8l3.9 2.8-.8-2.8h.8a4.4 4.4 0 0 0 4.3-4.4V8.6a4.4 4.4 0 0 0-4.3-4.4H7A4.4 4.4 0 0 0 2.7 8.6v5.2A4.4 4.4 0 0 0 7 18.2Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                </svg>
                <span class="icon-button-count"><?= e($commentsLabel) ?></span>
            </a>
        </div>
    </div>
</article>
