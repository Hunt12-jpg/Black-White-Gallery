<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Photo;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PhotoController extends Controller
{
    private const ALLOWED_IMAGE_TYPES = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'bmp', 'avif'];

    public function home(): View
    {
        $featuredPhotos = Photo::query()
            ->with(['user', 'album', 'likes', 'comments.user'])
            ->withCount(['likes', 'comments'])
            ->latest('tanggal_upload')
            ->take(5)
            ->get();

        return view('pages.home', [
            'featuredPhotos' => $featuredPhotos,
            'albums' => Album::query()
                ->with(['user', 'latestPhoto'])
                ->withCount('photos')
                ->latest()
                ->take(6)
                ->get(),
            'totalPhotos' => Photo::query()->count(),
            'totalUsers' => User::query()->count(),
            'totalAlbums' => Album::query()->count(),
            'totalComments' => \App\Models\Comment::query()->count(),
            'totalLikes' => \App\Models\PhotoLike::query()->count(),
            'latestPhoto' => Photo::query()->latest('tanggal_upload')->first(),
        ]);
    }

    public function index(Request $request): View
    {
        $selectedAlbum = null;
        $photosQuery = Photo::query()
            ->with(['user', 'album', 'likes', 'comments.user'])
            ->withCount(['likes', 'comments'])
            ->latest('tanggal_upload');

        if ($request->filled('album')) {
            $selectedAlbum = Album::query()->where('slug', $request->string('album'))->firstOrFail();
            $photosQuery->where('album_id', $selectedAlbum->id);
        }

        return view('pages.photos.index', [
            'photos' => $photosQuery->get(),
            'albums' => Album::query()
                ->with(['latestPhoto'])
                ->withCount('photos')
                ->latest()
                ->get(),
            'selectedAlbum' => $selectedAlbum,
        ]);
    }

    public function show(Photo $photo): View
    {
        $photo->load(['user', 'album', 'likes', 'comments.user']);
        $photo->loadCount(['likes', 'comments']);

        return view('pages.photos.show', [
            'photo' => $photo,
            'albums' => Album::query()
                ->with(['user', 'latestPhoto'])
                ->withCount('photos')
                ->latest()
                ->take(6)
                ->get(),
            'ownerAlbums' => auth()->check() && $photo->user_id === Auth::id()
                ? Auth::user()->albums()->latest()->get()
                : collect(),
            'relatedPhotos' => Photo::query()
                ->with(['user', 'album', 'likes', 'comments.user'])
                ->withCount(['likes', 'comments'])
                ->when($photo->album_id, fn ($query) => $query->where('album_id', $photo->album_id))
                ->whereKeyNot($photo->id)
                ->latest('tanggal_upload')
                ->take(4)
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('pages.photos.create', [
            'albums' => Auth::user()->albums()->latest()->get(),
        ]);
    }

    public function manage(): View
    {
        $user = Auth::user();

        return view('pages.photos.manage', [
            'photos' => $user->photos()
                ->with(['album', 'likes', 'comments.user'])
                ->withCount(['likes', 'comments'])
                ->latest('tanggal_upload')
                ->get(),
        ]);
    }

    public function edit(Photo $photo): View
    {
        abort_if($photo->user_id !== Auth::id(), 403);

        return view('pages.photos.edit', [
            'photo' => $photo,
            'albums' => Auth::user()->albums()->latest()->get(),
        ]);
    }

    public function delete(Photo $photo): View
    {
        abort_if($photo->user_id !== Auth::id(), 403);

        $photo->load(['album', 'user']);
        $photo->loadCount(['likes', 'comments']);

        return view('pages.photos.delete', [
            'photo' => $photo,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'album_id' => ['nullable', 'integer', 'exists:albums,id'],
                'judul_foto' => ['required', 'string', 'max:255'],
                'deskripsi_foto' => ['nullable', 'string', 'max:2000'],
                'foto' => ['required', File::image()->types(self::ALLOWED_IMAGE_TYPES)->max(2048)],
            ],
            [
                'album_id.exists' => 'Album yang dipilih tidak tersedia.',
                'judul_foto.required' => 'Judul foto wajib diisi.',
                'deskripsi_foto.max' => 'Deskripsi foto maksimal 2000 karakter.',
                'foto.required' => 'File foto wajib dipilih.',
                'foto.image' => 'File yang diunggah harus berupa gambar.',
                'foto.types' => 'Format gambar yang didukung: JPG, JPEG, PNG, WEBP, GIF, BMP, atau AVIF.',
                'foto.max' => 'Ukuran gambar maksimal 2 MB.',
            ],
        );

        $albumId = null;

        if (! empty($validated['album_id'])) {
            $album = Auth::user()->albums()->whereKey($validated['album_id'])->first();
            abort_if(! $album, 403);
            $albumId = $album->id;
        }

        $file = $request->file('foto');
        $filename = Str::uuid().'.'.$file->getClientOriginalExtension();

        Storage::disk('uploads')->putFileAs('', $file, $filename);

        $photo = Photo::query()->create([
            'user_id' => Auth::id(),
            'album_id' => $albumId,
            'judul_foto' => $validated['judul_foto'],
            'deskripsi_foto' => $validated['deskripsi_foto'] ?? null,
            'nama_file' => $filename,
            'tanggal_upload' => now(),
        ]);

        return redirect()->route('photos.show', $photo)->with('success', 'Foto berhasil ditambahkan ke galeri.');
    }

    public function destroy(Photo $photo): RedirectResponse
    {
        abort_if($photo->user_id !== Auth::id(), 403);

        $disk = Storage::disk('uploads');
        $disk->delete($photo->nama_file);

        $fullPath = $disk->path($photo->nama_file);

        if (is_file($fullPath)) {
            @unlink($fullPath);
        }

        $photo->delete();

        return redirect()->route('photos.manage')->with('success', 'Foto berhasil dihapus.');
    }

    public function update(Request $request, Photo $photo): RedirectResponse
    {
        abort_if($photo->user_id !== Auth::id(), 403);

        $validated = $request->validate(
            [
                'album_id' => ['nullable', 'integer', 'exists:albums,id'],
                'judul_foto' => ['required', 'string', 'max:255'],
                'deskripsi_foto' => ['nullable', 'string', 'max:2000'],
                'foto' => ['nullable', File::image()->types(self::ALLOWED_IMAGE_TYPES)->max(2048)],
            ],
            [
                'album_id.exists' => 'Album yang dipilih tidak tersedia.',
                'judul_foto.required' => 'Judul foto wajib diisi.',
                'deskripsi_foto.max' => 'Deskripsi foto maksimal 2000 karakter.',
                'foto.image' => 'File yang diunggah harus berupa gambar.',
                'foto.types' => 'Format gambar yang didukung: JPG, JPEG, PNG, WEBP, GIF, BMP, atau AVIF.',
                'foto.max' => 'Ukuran gambar maksimal 2 MB.',
            ],
        );

        $albumId = null;

        if (! empty($validated['album_id'])) {
            $album = Auth::user()->albums()->whereKey($validated['album_id'])->first();
            abort_if(! $album, 403);
            $albumId = $album->id;
        }

        $payload = [
            'album_id' => $albumId,
            'judul_foto' => $validated['judul_foto'],
            'deskripsi_foto' => $validated['deskripsi_foto'] ?? null,
        ];

        if ($request->hasFile('foto')) {
            $disk = Storage::disk('uploads');
            $oldFile = $photo->nama_file;
            $file = $request->file('foto');
            $filename = Str::uuid().'.'.$file->getClientOriginalExtension();

            $disk->putFileAs('', $file, $filename);
            $disk->delete($oldFile);

            $payload['nama_file'] = $filename;
            $payload['tanggal_upload'] = now();
        }

        $photo->update($payload);

        return redirect()->route('photos.show', $photo)->with('success', 'Foto berhasil diperbarui.');
    }

    public function updateAlbum(Request $request, Photo $photo): RedirectResponse
    {
        abort_if($photo->user_id !== Auth::id(), 403);

        $validated = $request->validate(
            [
                'album_id' => ['nullable', 'integer', 'exists:albums,id'],
            ],
            [
                'album_id.exists' => 'Album yang dipilih tidak tersedia.',
            ],
        );

        $albumId = null;

        if (! empty($validated['album_id'])) {
            $album = Auth::user()->albums()->whereKey($validated['album_id'])->first();
            abort_if(! $album, 403);
            $albumId = $album->id;
        }

        $photo->update([
            'album_id' => $albumId,
        ]);

        return redirect()
            ->route('photos.show', $photo)
            ->with('success', $albumId ? 'Foto berhasil dimasukkan ke album.' : 'Foto berhasil dilepas dari album.');
    }
}
