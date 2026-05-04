<?php $title = 'Edit Foto | Galeri Foto'; ?>
<?php include resource_path('views/pages/partials/header.php'); ?>

<section class="editor-shell">
    <div class="section-block">
        <div class="section-heading">
            <span class="eyebrow">Edit unggahan</span>
            <h1>Perbarui detail foto.</h1>
            <p>Ubah judul, deskripsi, album, atau file gambar.</p>
        </div>

        <div class="photo-stage card">
            <img src="<?= e($photo->url) ?>" alt="<?= e($photo->judul_foto) ?>" class="detail-photo-image">
        </div>
    </div>

    <form action="<?= e(route('photos.update', $photo)) ?>" method="POST" enctype="multipart/form-data" class="form-card card">
        <?= csrf_field() ?>
        <?= method_field('PUT') ?>

        <div class="section-heading">
            <h2>Perbarui detail foto</h2>
            <p>Biarkan file kosong jika tidak ingin mengganti gambar.</p>
        </div>

        <div class="field">
            <label for="album_id">Album</label>
            <select id="album_id" name="album_id" class="input">
                <option value="">Tanpa album</option>
                <?php foreach ($albums as $album) : ?>
                    <option value="<?= e($album->id) ?>" <?= (string) old('album_id', $photo->album_id) === (string) $album->id ? 'selected' : '' ?>>
                        <?= e($album->nama_album) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="field">
            <label for="judul_foto">Judul Foto</label>
            <input id="judul_foto" type="text" name="judul_foto" value="<?= e(old('judul_foto', $photo->judul_foto)) ?>" class="input" required>
        </div>

        <div class="field">
            <label for="deskripsi_foto">Deskripsi Foto</label>
            <textarea id="deskripsi_foto" name="deskripsi_foto" class="input textarea" rows="5"><?= e(old('deskripsi_foto', $photo->deskripsi_foto)) ?></textarea>
        </div>

        <div class="field">
            <label for="foto">Ganti File Gambar</label>
            <input id="foto" type="file" name="foto" class="input input-file" accept=".jpg,.jpeg,.png,.webp,.gif,.bmp,.avif">
            <small class="help">Opsional. Jika diisi, file lama akan diganti.</small>
        </div>

        <div class="form-actions">
            <button type="submit" class="button button-block">Simpan Perubahan</button>
            <a href="<?= e(route('photos.show', $photo)) ?>" class="button button-secondary button-block">Kembali ke Detail</a>
        </div>
    </form>
</section>

<?php include resource_path('views/pages/partials/footer.php'); ?>
