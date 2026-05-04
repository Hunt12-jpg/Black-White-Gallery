<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Comment;
use App\Models\Photo;
use App\Models\PhotoLike;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = Auth::user();
        $myPhotoIds = $user->photos()->pluck('id');

        return view('pages.dashboard', [
            'myPhotos' => $user->photos()
                ->with(['album', 'likes', 'comments.user'])
                ->withCount(['likes', 'comments'])
                ->latest('tanggal_upload')
                ->take(6)
                ->get(),
            'myAlbums' => $user->albums()
                ->with(['latestPhoto'])
                ->withCount('photos')
                ->latest()
                ->take(5)
                ->get(),
            'totalUserPhotos' => $user->photos()->count(),
            'totalUserAlbums' => $user->albums()->count(),
            'totalGalleryPhotos' => Photo::query()->count(),
            'totalReceivedLikes' => PhotoLike::query()->whereIn('photo_id', $myPhotoIds)->count(),
            'totalReceivedComments' => Comment::query()->whereIn('photo_id', $myPhotoIds)->count(),
            'latestUploadAt' => $user->photos()->latest('tanggal_upload')->value('tanggal_upload'),
            'recentComments' => Comment::query()
                ->with(['user', 'photo'])
                ->whereIn('photo_id', $myPhotoIds)
                ->latest()
                ->take(4)
                ->get(),
            'recentAlbums' => Album::query()
                ->with(['latestPhoto', 'user'])
                ->withCount('photos')
                ->latest()
                ->take(4)
                ->get(),
            'communityAlbums' => Album::query()
                ->where('user_id', '!=', $user->id)
                ->with(['latestPhoto', 'user'])
                ->withCount('photos')
                ->latest()
                ->take(4)
                ->get(),
            'communityPhotos' => Photo::query()
                ->where('user_id', '!=', $user->id)
                ->with(['user', 'album', 'likes', 'comments.user'])
                ->withCount(['likes', 'comments'])
                ->latest('tanggal_upload')
                ->take(4)
                ->get(),
        ]);
    }
}
