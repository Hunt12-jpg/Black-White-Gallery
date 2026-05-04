<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function __invoke(Photo $photo): RedirectResponse
    {
        $existingLike = $photo->likes()->where('user_id', Auth::id())->first();

        if ($existingLike) {
            $existingLike->delete();

            return back()->with('success', 'Like pada foto dibatalkan.');
        }

        $photo->likes()->create([
            'user_id' => Auth::id(),
        ]);

        return back()->with('success', 'Foto berhasil disukai.');
    }
}
