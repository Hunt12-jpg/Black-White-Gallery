<?php $title = 'Tambah Foto | Galeri Foto'; ?>
<?php include resource_path('views/pages/partials/header.php'); ?>

<section class="editor-shell">
    <div class="section-block">
        <div class="section-heading">
            <span class="eyebrow">Upload studio</span>
            <h1>Unggah foto baru.</h1>
            <p>Pilih album agar koleksi tetap rapi sejak awal.</p>
        </div>

        <div class="feature-list">
            <div class="mini-card">
                <strong>Album terhubung</strong>
                <p>Foto lebih mudah dicari dan ditata.</p>
            </div>
            <div class="mini-card">
                <strong>Interaktif</strong>
                <p>Foto bisa menerima like dan komentar.</p>
            </div>
        </div>
    </div>

    <form action="<?= e(route('photos.store')) ?>" method="POST" enctype="multipart/form-data" class="form-card card">
        <?= csrf_field() ?>

        <div class="section-heading">
            <h2>Detail unggahan</h2>
            <p>Format didukung: JPG, PNG, WEBP, GIF, BMP, AVIF. Maksimal 2 MB.</p>
        </div>

        <div class="field">
            <label for="album_id">Album</label>
            <select id="album_id" name="album_id" class="input">
                <option value="">Tanpa album</option>
                <?php foreach ($albums as $album) : ?>
                    <option value="<?= e($album->id) ?>" <?= (string) old('album_id') === (string) $album->id ? 'selected' : '' ?>>
                        <?= e($album->nama_album) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <small class="help">Pilih album jika kamu ingin foto langsung masuk ke koleksi tertentu.</small>
        </div>

        <div class="field">
            <label for="judul_foto">Judul Foto</label>
            <input id="judul_foto" type="text" name="judul_foto" value="<?= e(old('judul_foto')) ?>" class="input" placeholder="Tulis judul foto yang singkat dan menarik" required>
            <small class="help">Contoh: Golden Sunset, Lobi Hotel, atau Malam Elegan.</small>
        </div>

        <div class="field">
            <label for="deskripsi_foto">Deskripsi Foto</label>
            <textarea id="deskripsi_foto" name="deskripsi_foto" class="input textarea" rows="5" placeholder="Ceritakan konteks, suasana, atau detail menarik dari foto ini"><?= e(old('deskripsi_foto')) ?></textarea>
            <small class="help">Opsional, tetapi membantu pengunjung memahami cerita di balik foto.</small>
        </div>

        <div class="field">
            <label for="foto">File Gambar</label>
            <input id="foto" type="file" name="foto" class="input input-file" accept=".jpg,.jpeg,.png,.webp,.gif,.bmp,.avif" required>
            <small class="help">Ukuran maksimal 2 MB.</small>
        </div>

        <div class="form-actions">
            <button type="submit" class="button button-block">Unggah ke Galeri</button>
            <a href="<?= e(route('albums.create')) ?>" class="button button-secondary button-block">Buat Album Baru</a>
        </div>
    </form>
</section>

<?php include resource_path('views/pages/partials/footer.php'); ?>
