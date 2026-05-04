<?php $title = $photo->judul_foto.' | Detail Foto'; ?>
<?php include resource_path('views/pages/partials/header.php'); ?>

<section class="photo-detail-layout">
    <div class="section-block photo-detail-main">
        <div class="section-heading">
            <span class="eyebrow">Detail foto</span>
            <h1><?= e($photo->judul_foto) ?></h1>
            <div class="photo-subtext detail-subtext">
                <span><?= e($photo->user->username) ?></span>
                <span class="dot-separator"></span>
                <span><?= e($photo->tanggal_upload->format('d M Y')) ?></span>
                <?php if ($photo->album) : ?>
                    <span class="dot-separator"></span>
                    <span><?= e($photo->album->nama_album) ?></span>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($photo->deskripsi_foto) : ?>
            <div class="photo-description card">
                <p><?= nl2br(e($photo->deskripsi_foto)) ?></p>
            </div>
        <?php endif; ?>

        <div class="photo-stage card">
            <button
                type="button"
                class="photo-stage-trigger"
                data-photo-lightbox-open
                aria-label="Lihat foto ukuran penuh"
            >
                <img src="<?= e($photo->url) ?>" alt="<?= e($photo->judul_foto) ?>" class="detail-photo-image">
                <span class="photo-stage-hint">Tap untuk full size</span>
            </button>
        </div>

        <div class="photo-detail-toolbar">
            <?php if (auth()->check()) : ?>
                <form action="<?= e(route('photos.like', $photo)) ?>" method="POST" class="inline-form">
                    <?= csrf_field() ?>
                    <button
                        type="submit"
                        class="icon-button icon-button-large <?= $photo->isLikedBy(auth()->user()) ? 'is-active' : '' ?>"
                        aria-label="<?= $photo->isLikedBy(auth()->user()) ? 'Batalkan suka' : 'Sukai foto' ?>"
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true" class="icon-button-symbol">
                            <path d="M12 20.4 4.9 13.7a4.8 4.8 0 0 1 6.8-6.8L12 7.2l.3-.3a4.8 4.8 0 1 1 6.8 6.8L12 20.4Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                        </svg>
                        <span class="icon-button-count"><?= e($photo->likes_count) ?></span>
                    </button>
                </form>
            <?php endif; ?>

            <a href="#comments" class="icon-button icon-button-large" aria-label="Buka komentar foto">
                <svg viewBox="0 0 24 24" aria-hidden="true" class="icon-button-symbol">
                    <path d="M7 18.2h5.8l3.9 2.8-.8-2.8h.8a4.4 4.4 0 0 0 4.3-4.4V8.6a4.4 4.4 0 0 0-4.3-4.4H7A4.4 4.4 0 0 0 2.7 8.6v5.2A4.4 4.4 0 0 0 7 18.2Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                </svg>
                <span class="icon-button-count"><?= e($photo->comments_count) ?></span>
            </a>

            <?php if ($photo->album) : ?>
                <a href="<?= e(route('albums.show', $photo->album)) ?>" class="button button-secondary">Album</a>
            <?php endif; ?>
        </div>

        <?php if (auth()->id() === $photo->user_id) : ?>
            <div class="photo-album-panel card">
                <div class="section-heading">
                    <span class="eyebrow">Atur album</span>
                    <h2><?= $photo->album ? 'Pindahkan foto ke album lain' : 'Masukkan foto ke album' ?></h2>
                    <p>
                        <?= $photo->album
                            ? 'Foto ini sedang ada di album '.$photo->album->nama_album.'. Kamu bisa memindahkannya atau melepasnya dari album.'
                            : 'Pilih album agar foto yang sudah publish tetap bisa dirapikan kapan saja.' ?>
                    </p>
                </div>

                <?php if ($ownerAlbums->isEmpty()) : ?>
                    <div class="empty-state card">
                        <h3>Belum ada album pribadi</h3>
                        <p>Buat album dulu supaya foto ini bisa langsung dimasukkan ke koleksi tertentu.</p>
                        <a href="<?= e(route('albums.create')) ?>" class="button button-secondary">Buat Album</a>
                    </div>
                <?php else : ?>
                    <form action="<?= e(route('photos.album.update', $photo)) ?>" method="POST" class="photo-album-form">
                        <?= csrf_field() ?>
                        <div class="field">
                            <label for="album_id">Pilih Album</label>
                            <select id="album_id" name="album_id" class="input">
                                <option value="">Tanpa album</option>
                                <?php foreach ($ownerAlbums as $albumOption) : ?>
                                    <option value="<?= e($albumOption->id) ?>" <?= (string) old('album_id', $photo->album_id) === (string) $albumOption->id ? 'selected' : '' ?>>
                                        <?= e($albumOption->nama_album) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="photo-album-actions">
                            <button type="submit" class="button">Simpan Album</button>
                            <a href="<?= e(route('photos.edit', $photo)) ?>" class="button button-secondary">Edit Lengkap</a>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <aside class="photo-detail-side" id="comments">
        <section class="section-block">
            <div class="section-heading">
                <span class="eyebrow">Komentar</span>
                <h2><?= e($photo->comments_count) ?> komentar</h2>
            </div>

            <?php if (auth()->check()) : ?>
                <form action="<?= e(route('photos.comments.store', $photo)) ?>" method="POST" class="comment-form">
                    <?= csrf_field() ?>
                    <div class="field">
                        <textarea
                            id="isi_komentar"
                            name="isi_komentar"
                            class="input textarea"
                            rows="3"
                            placeholder="Tulis komentar singkat..."
                            required
                        ><?= e(old('isi_komentar')) ?></textarea>
                    </div>
                    <button type="submit" class="button button-block">Kirim</button>
                </form>
            <?php endif; ?>

            <?php if ($photo->comments->isEmpty()) : ?>
                <div class="empty-state card">
                    <h3>Belum ada komentar</h3>
                    <p>Jadilah yang pertama memberi tanggapan pada foto ini.</p>
                </div>
            <?php else : ?>
                <div class="comment-feed">
                    <?php foreach ($photo->comments as $comment) : ?>
                        <article class="comment-feed-item card">
                            <div class="photo-meta">
                                <span class="chip"><?= e($comment->user->username) ?></span>
                                <span><?= e($comment->created_at->format('d M Y')) ?></span>
                            </div>
                            <p><?= e($comment->isi_komentar) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </aside>
</section>

<div class="photo-lightbox" data-photo-lightbox hidden>
    <button type="button" class="photo-lightbox-backdrop" data-photo-lightbox-close aria-label="Tutup preview foto"></button>
    <div class="photo-lightbox-panel" role="dialog" aria-modal="true" aria-label="Preview foto ukuran penuh">
        <div class="photo-lightbox-head">
            <span class="eyebrow">Preview</span>
            <button type="button" class="photo-lightbox-close" data-photo-lightbox-close aria-label="Tutup preview">
                Tutup
            </button>
        </div>
        <div class="photo-lightbox-frame">
            <img src="<?= e($photo->url) ?>" alt="<?= e($photo->judul_foto) ?>" class="photo-lightbox-image">
        </div>
    </div>
</div>

<?php if ($relatedPhotos->isNotEmpty()) : ?>
    <section class="section-block">
        <div class="section-heading split-heading">
            <div>
                <span class="eyebrow">Foto terkait</span>
                <h2>Koleksi lain yang masih relevan</h2>
            </div>
            <a href="<?= e(route('photos.index')) ?>" class="text-link">Kembali ke galeri</a>
        </div>

        <div class="masonry-grid masonry-grid-two">
            <?php foreach ($relatedPhotos as $photo) : ?>
                <?php
                $cardMode = 'compact';
                $showQuickComment = false;
                $showDeleteAction = false;
                include resource_path('views/pages/partials/photo-card.php');
                ?>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<section class="section-block">
    <div class="section-heading split-heading">
        <div>
            <span class="eyebrow">Album lain</span>
            <h2>Jelajahi koleksi lain</h2>
        </div>
        <a href="<?= e(route('albums.index')) ?>" class="button button-secondary">Semua Album</a>
    </div>
    <div class="album-grid compact-album-grid">
        <?php foreach ($albums as $album) : ?>
            <?php include resource_path('views/pages/partials/album-card.php'); ?>
        <?php endforeach; ?>
    </div>
</section>

<script>
    (() => {
        const openButton = document.querySelector('[data-photo-lightbox-open]');
        const lightbox = document.querySelector('[data-photo-lightbox]');

        if (!openButton || !lightbox) {
            return;
        }

        const closeButtons = lightbox.querySelectorAll('[data-photo-lightbox-close]');
        const panel = lightbox.querySelector('.photo-lightbox-panel');

        const setLightboxState = (isOpen) => {
            lightbox.hidden = !isOpen;
            lightbox.classList.toggle('is-open', isOpen);
            document.body.classList.toggle('photo-lightbox-open', isOpen);

            if (isOpen) {
                requestAnimationFrame(() => panel?.classList.add('is-ready'));
                return;
            }

            panel?.classList.remove('is-ready');
        };

        openButton.addEventListener('click', () => setLightboxState(true));
        closeButtons.forEach((button) => {
            button.addEventListener('click', () => setLightboxState(false));
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && lightbox.classList.contains('is-open')) {
                setLightboxState(false);
            }
        });
    })();
</script>

<?php include resource_path('views/pages/partials/footer.php'); ?>
