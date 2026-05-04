<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\Photo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PhotoGalleryTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_gallery(): void
    {
        $photo = Photo::factory()->create([
            'judul_foto' => 'Pantai Senja',
        ]);

        $response = $this->get('/galeri');

        $response->assertOk();
        $response->assertSee('Pantai Senja');
        $response->assertSee($photo->user->username);
    }

    public function test_authenticated_user_can_upload_photo(): void
    {
        Storage::fake('uploads');
        $user = User::factory()->create();
        $path = tempnam(sys_get_temp_dir(), 'photo-test');

        file_put_contents(
            $path,
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAusB9sWwaP8AAAAASUVORK5CYII='),
        );

        $response = $this->actingAs($user)->post('/foto', [
            'judul_foto' => 'Langit Pagi',
            'deskripsi_foto' => 'Langit pagi dengan cahaya lembut di ufuk timur.',
            'foto' => new UploadedFile($path, 'langit.png', 'image/png', null, true),
        ]);

        $photo = Photo::query()->first();

        $response->assertRedirect("/foto/{$photo->id}");
        $this->assertDatabaseHas('photos', [
            'judul_foto' => 'Langit Pagi',
            'deskripsi_foto' => 'Langit pagi dengan cahaya lembut di ufuk timur.',
            'user_id' => $user->id,
        ]);

        Storage::disk('uploads')->assertExists($photo->nama_file);
        @unlink($path);
    }

    public function test_user_can_delete_own_photo(): void
    {
        Storage::fake('uploads');
        $user = User::factory()->create();
        Storage::disk('uploads')->put('foto-saya.jpg', 'dummy');

        $photo = Photo::factory()->create([
            'user_id' => $user->id,
            'nama_file' => 'foto-saya.jpg',
        ]);

        $response = $this->actingAs($user)->delete("/foto/{$photo->id}");

        $response->assertRedirect();
        $this->assertDatabaseMissing('photos', ['id' => $photo->id]);
    }

    public function test_authenticated_user_can_create_album(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/album', [
            'nama_album' => 'Liburan Keluarga',
            'deskripsi' => 'Kumpulan momen hangat saat liburan bersama keluarga.',
        ]);

        $album = Album::query()->first();

        $response->assertRedirect("/album/{$album->slug}");
        $this->assertDatabaseHas('albums', [
            'user_id' => $user->id,
            'nama_album' => 'Liburan Keluarga',
            'slug' => 'liburan-keluarga',
        ]);
    }

    public function test_authenticated_user_can_like_and_unlike_photo(): void
    {
        $user = User::factory()->create();
        $photo = Photo::factory()->create();

        $this->actingAs($user)->post("/foto/{$photo->id}/suka")
            ->assertRedirect();

        $this->assertDatabaseHas('photo_likes', [
            'photo_id' => $photo->id,
            'user_id' => $user->id,
        ]);

        $this->actingAs($user)->post("/foto/{$photo->id}/suka")
            ->assertRedirect();

        $this->assertDatabaseMissing('photo_likes', [
            'photo_id' => $photo->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_authenticated_user_can_comment_on_photo(): void
    {
        $user = User::factory()->create();
        $photo = Photo::factory()->create();

        $response = $this->actingAs($user)->post("/foto/{$photo->id}/komentar", [
            'isi_komentar' => 'Komposisi fotonya keren dan pencahayaannya pas.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('comments', [
            'photo_id' => $photo->id,
            'user_id' => $user->id,
            'isi_komentar' => 'Komposisi fotonya keren dan pencahayaannya pas.',
        ]);
    }

    public function test_authenticated_user_can_view_manage_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard/foto')
            ->assertOk()
            ->assertSee('Manajemen foto');

        $this->actingAs($user)->get('/dashboard/album')
            ->assertOk()
            ->assertSee('Manajemen album');
    }

    public function test_authenticated_user_can_open_create_pages_without_route_conflict(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/foto/tambah')
            ->assertOk()
            ->assertSee('Unggah foto baru');

        $this->actingAs($user)->get('/album/tambah')
            ->assertOk()
            ->assertSee('Buat album baru');
    }

    public function test_authenticated_user_can_update_photo(): void
    {
        $user = User::factory()->create();
        $album = Album::factory()->create(['user_id' => $user->id]);
        $photo = Photo::factory()->create([
            'user_id' => $user->id,
            'judul_foto' => 'Judul Lama',
            'deskripsi_foto' => 'Deskripsi lama',
        ]);

        $response = $this->actingAs($user)->put("/foto/{$photo->id}", [
            'album_id' => $album->id,
            'judul_foto' => 'Judul Baru',
            'deskripsi_foto' => 'Deskripsi baru yang lebih lengkap.',
        ]);

        $response->assertRedirect("/foto/{$photo->id}");
        $this->assertDatabaseHas('photos', [
            'id' => $photo->id,
            'album_id' => $album->id,
            'judul_foto' => 'Judul Baru',
            'deskripsi_foto' => 'Deskripsi baru yang lebih lengkap.',
        ]);
    }

    public function test_authenticated_user_can_update_album(): void
    {
        $user = User::factory()->create();
        $album = Album::factory()->create([
            'user_id' => $user->id,
            'nama_album' => 'Album Lama',
            'slug' => 'album-lama',
        ]);

        $response = $this->actingAs($user)->put("/album/{$album->slug}", [
            'nama_album' => 'Album Baru',
            'deskripsi' => 'Deskripsi album yang diperbarui.',
        ]);

        $response->assertRedirect('/album/album-baru');
        $this->assertDatabaseHas('albums', [
            'id' => $album->id,
            'nama_album' => 'Album Baru',
            'slug' => 'album-baru',
            'deskripsi' => 'Deskripsi album yang diperbarui.',
        ]);
    }

    public function test_authenticated_user_can_add_existing_photo_to_album_from_edit_page(): void
    {
        $user = User::factory()->create();
        $album = Album::factory()->create([
            'user_id' => $user->id,
            'slug' => 'album-saya',
        ]);
        $photo = Photo::factory()->create([
            'user_id' => $user->id,
            'album_id' => null,
        ]);

        $response = $this->actingAs($user)->put("/album/{$album->slug}", [
            'nama_album' => $album->nama_album,
            'deskripsi' => $album->deskripsi,
            'existing_photo_ids' => [$photo->id],
        ]);

        $response->assertRedirect("/album/{$album->slug}");
        $this->assertDatabaseHas('photos', [
            'id' => $photo->id,
            'album_id' => $album->id,
        ]);
    }

    public function test_authenticated_user_can_upload_new_photo_while_editing_album(): void
    {
        Storage::fake('uploads');
        $user = User::factory()->create();
        $album = Album::factory()->create([
            'user_id' => $user->id,
            'slug' => 'album-edit',
        ]);
        $path = tempnam(sys_get_temp_dir(), 'album-photo-test');

        file_put_contents(
            $path,
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAusB9sWwaP8AAAAASUVORK5CYII='),
        );

        $response = $this->actingAs($user)->put("/album/{$album->slug}", [
            'nama_album' => $album->nama_album,
            'deskripsi' => $album->deskripsi,
            'new_photo_title' => 'Foto Baru Album',
            'new_photo_description' => 'Foto ini ditambahkan dari halaman edit album.',
            'new_photo_file' => new UploadedFile($path, 'album-baru.png', 'image/png', null, true),
        ]);

        $response->assertRedirect("/album/{$album->slug}");

        $this->assertDatabaseHas('photos', [
            'user_id' => $user->id,
            'album_id' => $album->id,
            'judul_foto' => 'Foto Baru Album',
            'deskripsi_foto' => 'Foto ini ditambahkan dari halaman edit album.',
        ]);

        $uploadedPhoto = Photo::query()->where('judul_foto', 'Foto Baru Album')->firstOrFail();
        Storage::disk('uploads')->assertExists($uploadedPhoto->nama_file);
        @unlink($path);
    }

    public function test_authenticated_user_can_view_delete_pages(): void
    {
        $user = User::factory()->create();
        $album = Album::factory()->create(['user_id' => $user->id]);
        $photo = Photo::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)->get("/foto/{$photo->id}/hapus")
            ->assertOk()
            ->assertSee('Yakin ingin menghapus foto ini?');

        $this->actingAs($user)->get("/album/{$album->slug}/hapus")
            ->assertOk()
            ->assertSee('Yakin ingin menghapus album ini?');
    }

    public function test_authenticated_user_can_delete_album(): void
    {
        $user = User::factory()->create();
        $album = Album::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->delete("/album/{$album->slug}");

        $response->assertRedirect('/dashboard/album');
        $this->assertDatabaseMissing('albums', ['id' => $album->id]);
    }
}
