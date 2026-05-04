<?php $title = 'Edit Album | Galeri Foto'; ?>
<?php include resource_path('views/pages/partials/header.php'); ?>

<section class="editor-shell album-edit-shell">
    <div class="section-block album-edit-summary">
        <div class="section-heading">
            <span class="eyebrow">Edit album</span>
            <h1>Perbarui album.</h1>
            <p>Ubah nama atau deskripsi sesuai kebutuhan.</p>
        </div>

        <div class="mini-card">
            <strong><?= e($album->nama_album) ?></strong>
            <p><?= e($album->deskripsi ?: 'Album ini belum memiliki deskripsi.') ?></p>
        </div>
    </div>

    <form action="<?= e(route('albums.update', $album)) ?>" method="POST" enctype="multipart/form-data" class="form-card card album-edit-form">
        <?= csrf_field() ?>
        <?= method_field('PUT') ?>

        <div class="album-edit-grid">
            <div class="album-edit-panel album-edit-panel-info">
                <div class="section-heading">
                    <h2>Perbarui informasi album</h2>
                    <p>Slug akan ikut berubah saat nama album diganti. Kamu juga bisa menambah isi album dari form ini.</p>
                </div>

                <div class="field">
                    <label for="nama_album">Nama Album</label>
                    <input id="nama_album" type="text" name="nama_album" value="<?= e(old('nama_album', $album->nama_album)) ?>" class="input" required>
                </div>

                <div class="field">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" class="input textarea" rows="5"><?= e(old('deskripsi', $album->deskripsi)) ?></textarea>
                </div>
            </div>

            <div class="album-edit-panel album-edit-panel-upload">
                <div class="section-heading">
                    <h2>Tambah foto baru ke album</h2>
                    <p>Upload foto baru di sini jika kamu ingin langsung menambahkan konten baru ke album ini.</p>
                </div>

                <div class="field">
                    <label for="new_photo_title">Judul Foto Baru</label>
                    <input id="new_photo_title" type="text" name="new_photo_title" value="<?= e(old('new_photo_title')) ?>" class="input" placeholder="Contoh: Senja di teras hotel">
                </div>

                <div class="field">
                    <label for="new_photo_description">Deskripsi Foto Baru</label>
                    <textarea id="new_photo_description" name="new_photo_description" class="input textarea" rows="4" placeholder="Opsional, tambahkan cerita singkat untuk foto baru ini."><?= e(old('new_photo_description')) ?></textarea>
                </div>

                <div class="field">
                    <label for="new_photo_file">File Gambar Baru</label>
                    <input id="new_photo_file" type="file" name="new_photo_file" class="input input-file" accept=".jpg,.jpeg,.png,.webp,.gif,.bmp,.avif">
                    <small class="help">Format didukung: JPG, PNG, WEBP, GIF, BMP, AVIF. Maksimal 2 MB.</small>
                </div>
            </div>
        </div>

        <div class="album-edit-panel album-edit-panel-library">
            <div class="section-heading">
                <h2>Ambil dari foto yang sudah dipublish</h2>
                <p>Pilih foto milikmu yang sudah ada di galeri untuk dimasukkan ke album ini. Jika foto saat ini ada di album lain, album foto tersebut akan dipindahkan ke sini.</p>
            </div>

            <?php $selectedExistingPhotoIds = collect(old('existing_photo_ids', []))->map(fn ($id) => (string) $id)->all(); ?>
            <?php if ($availablePhotos->isNotEmpty()) : ?>
                <div class="photo-picker-grid">
                    <?php foreach ($availablePhotos as $photo) : ?>
                        <label class="photo-picker-card">
                            <input
                                type="checkbox"
                                name="existing_photo_ids[]"
                                value="<?= e($photo->id) ?>"
                                class="photo-picker-checkbox"
                                <?= in_array((string) $photo->id, $selectedExistingPhotoIds, true) ? 'checked' : '' ?>
                            >
                            <img src="<?= e($photo->url) ?>" alt="<?= e($photo->judul_foto) ?>" class="photo-picker-image">
                            <span class="photo-picker-copy">
                                <strong><?= e($photo->judul_foto) ?></strong>
                                <small>
                                    <?= e($photo->album?->nama_album ? 'Saat ini di album: '.$photo->album->nama_album : 'Belum masuk album mana pun') ?>
                                </small>
                            </span>
                        </label>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <div class="mini-card">
                    <strong>Belum ada foto tersedia</strong>
                    <p>Semua foto milikmu sudah berada di album ini, atau kamu belum punya foto yang bisa ditambahkan.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="form-actions album-edit-actions">
            <button type="submit" class="button button-block">Simpan Album</button>
            <a href="<?= e(route('albums.show', $album)) ?>" class="button button-secondary button-block">Kembali ke Album</a>
        </div>
    </form>
</section>

<?php include resource_path('views/pages/partials/footer.php'); ?>
