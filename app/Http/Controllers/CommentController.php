<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Photo $photo): RedirectResponse
    {
        $validated = $request->validate(
            [
                'isi_komentar' => ['required', 'string', 'min:2', 'max:1000'],
            ],
            [
                'isi_komentar.required' => 'Komentar tidak boleh kosong.',
                'isi_komentar.min' => 'Komentar minimal 2 karakter.',
                'isi_komentar.max' => 'Komentar maksimal 1000 karakter.',
            ],
        );

        $photo->comments()->create([
            'user_id' => Auth::id(),
            'isi_komentar' => $validated['isi_komentar'],
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan.');
    }
}
    