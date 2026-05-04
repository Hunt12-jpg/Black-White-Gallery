# Galeri Foto

Aplikasi galeri foto sederhana berbasis Laravel yang memenuhi kebutuhan:

- Login
- Register
- Logout
- Tambah foto
- Lihat galeri
- Hapus foto milik sendiri

## Halaman

- `/` beranda aplikasi
- `/login` halaman login
- `/register` halaman register
- `/dashboard` dashboard user
- `/galeri` halaman galeri
- `/foto/tambah` form tambah foto

## Fitur Utama

- Autentikasi user dengan session Laravel
- Upload gambar ke folder `public/uploads`
- Penyimpanan data foto ke tabel `photos`
- Galeri grid dengan informasi pemilik dan tanggal upload
- Hapus foto oleh pemilik foto

## Struktur Database

Tabel `users`

- `id`
- `username`
- `name`
- `email`
- `password`

Tabel `photos`

- `id`
- `judul_foto`
- `nama_file`
- `tanggal_upload`
- `user_id`

## Menjalankan Proyek

1. Install dependency:

```bash
composer install
```

2. Atur koneksi database di file `.env`.

Contoh untuk MySQL/phpMyAdmin:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=galeri_foto
DB_USERNAME=root
DB_PASSWORD=
```

3. Jalankan migrasi:

```bash
php artisan migrate
```

4. Jalankan server:

```bash
php artisan serve
```

## Testing

```bash
php artisan test
```

Status terakhir: `8 passed`.
