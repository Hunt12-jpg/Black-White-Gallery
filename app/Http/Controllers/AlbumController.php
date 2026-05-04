<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Photo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use Illuminate\View\View;

class AlbumController extends Controller
{
    private const ALLOWED_IMAGE_TYPES = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'bmp', 'avif'];

    public function index(): View
    {
        return view('pages.albums.index', [
            'albums' => Album::query()
                ->with(['user', 'latestPhoto'])
                ->withCount('photos')
                ->latest()
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('pages.albums.create');
    }

    public function manage(): View
    {
        return view('pages.albums.manage', [
            'albums' => Auth::user()->albums()
                ->with(['user', 'latestPhoto'])
                ->withCount('photos')
                ->latest()
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'nama_album' => ['required', 'string', 'max:255'],
                'deskripsi' => ['nullable', 'string', 'max:1000'],
            ],
            [
                'nama_album.required' => 'Nama album wajib diisi.',
                'deskripsi.max' => 'Deskripsi album maksimal 1000 karakter.',
            ],
        );

        $album = Album::query()->create([
            'user_id' => Auth::id(),
            'nama_album' => $validated['nama_album'],
            'slug' => $this->generateUniqueSlug($validated['nama_album']),
            'deskripsi' => $validated['deskripsi'] ?? null,
        ]);

        return redirect()->route('albums.show', $album)->with('success', 'Album baru berhasil dibuat.');
    }

    public function show(Album $album): View
    {
        $album->load(['user', 'latestPhoto']);

        return view('pages.albums.show', [
            'album' => $album,
            'photos' => $album->photos()
                ->with(['user', 'album', 'likes', 'comments.user'])
                ->withCount(['likes', 'comments'])
                ->latest('tanggal_upload')
                ->get(),
            'albums' => Album::query()
                ->with(['user', 'latestPhoto'])
                ->withCount('photos')
                ->latest()
                ->take(8)
                ->get(),
        ]);
    }

    public function edit(Album $album): View
    {
        abort_if($album->user_id !== Auth::id(), 403);

        return view('pages.albums.edit', [
            'album' => $album,
            'availablePhotos' => Auth::user()->photos()
                ->with('album')
                ->where(function ($query) use ($album) {
                    $query->whereNull('album_id')
                        ->orWhere('album_id', '!=', $album->id);
                })
                ->latest('tanggal_upload')
                ->get(),
        ]);
    }

    public function delete(Album $album): View
    {
        abort_if($album->user_id !== Auth::id(), 403);

        $album->load(['user', 'latestPhoto']);
        $album->loadCount('photos');

        return view('pages.albums.delete', [
            'album' => $album,
        ]);
    }

    public function update(Request $request, Album $album): RedirectResponse
    {
        abort_if($album->user_id !== Auth::id(), 403);

        $validated = $request->validate(
            [
                'nama_album' => ['required', 'string', 'max:255'],
                'deskripsi' => ['nullable', 'string', 'max:1000'],
                'existing_photo_ids' => ['nullable', 'array'],
                'existing_photo_ids.*' => [
                    'integer',
                    Rule::exists('photos', 'id')->where(fn ($query) => $query->where('user_id', Auth::id())),
                ],
                'new_photo_title' => ['nullable', 'string', 'max:255', 'required_with:new_photo_file'],
                'new_photo_description' => ['nullable', 'string', 'max:2000'],
                'new_photo_file' => [
                    'nullable',
                    'required_with:new_photo_title,new_photo_description',
                    File::image()->types(self::ALLOWED_IMAGE_TYPES)->max(2048),
                ],
            ],
            [
                'nama_album.required' => 'Nama album wajib diisi.',
                'deskripsi.max' => 'Deskripsi album maksimal 1000 karakter.',
                'existing_photo_ids.*.exists' => 'Salah satu foto yang dipilih tidak tersedia.',
                'new_photo_title.required_with' => 'Judul foto baru wajib diisi saat kamu mengunggah file.',
                'new_photo_description.max' => 'Deskripsi foto baru maksimal 2000 karakter.',
                'new_photo_file.required_with' => 'File foto baru wajib dipilih jika kamu mengisi data unggahan.',
                'new_photo_file.image' => 'File yang diunggah harus berupa gambar.',
                'new_photo_file.types' => 'Format gambar yang didukung: JPG, JPEG, PNG, WEBP, GIF, BMP, atau AVIF.',
                'new_photo_file.max' => 'Ukuran gambar maksimal 2 MB.',
            ],
        );

        $album->update([
            'nama_album' => $validated['nama_album'],
            'slug' => $validated['nama_album'] !== $album->nama_album
                ? $this->generateUniqueSlug($validated['nama_album'])
                : $album->slug,
            'deskripsi' => $validated['deskripsi'] ?? null,
        ]);

        $attachedExistingPhotoIds = collect($validated['existing_photo_ids'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($attachedExistingPhotoIds->isNotEmpty()) {
            Photo::query()
                ->where('user_id', Auth::id())
                ->whereKey($attachedExistingPhotoIds)
                ->update([
                    'album_id' => $album->id,
                ]);
        }

        $uploadedNewPhoto = false;

        if ($request->hasFile('new_photo_file')) {
            $file = $request->file('new_photo_file');
            $filename = Str::uuid().'.'.$file->getClientOriginalExtension();

            Storage::disk('uploads')->putFileAs('', $file, $filename);

            Photo::query()->create([
                'user_id' => Auth::id(),
                'album_id' => $album->id,
                'judul_foto' => $validated['new_photo_title'],
                'deskripsi_foto' => $validated['new_photo_description'] ?? null,
                'nama_file' => $filename,
                'tanggal_upload' => now(),
            ]);

            $uploadedNewPhoto = true;
        }

        $messages = ['Album berhasil diperbarui.'];

        if ($attachedExistingPhotoIds->isNotEmpty()) {
            $messages[] = $attachedExistingPhotoIds->count().' foto yang sudah dipublish ditambahkan ke album ini.';
        }

        if ($uploadedNewPhoto) {
            $messages[] = 'Foto baru berhasil diunggah langsung ke album ini.';
        }

        return redirect()->route('albums.show', $album)->with('success', implode(' ', $messages));
    }

    public function destroy(Album $album): RedirectResponse
    {
        abort_if($album->user_id !== Auth::id(), 403);

        $album->delete();

        return redirect()->route('albums.manage')->with('success', 'Album berhasil dihapus.');
    }

    private function generateUniqueSlug(string $name): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug !== '' ? $baseSlug : 'album';
        $counter = 1;

        while (Album::query()->where('slug', $slug)->exists()) {
            $slug = ($baseSlug !== '' ? $baseSlug : 'album').'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
