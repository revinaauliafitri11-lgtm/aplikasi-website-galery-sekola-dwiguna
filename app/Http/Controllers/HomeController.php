<?php

namespace App\Http\Controllers;

use App\Enums\AlbumCategory;
use App\Models\Album;
use App\Models\Photo;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

class HomeController extends Controller
{
    public function index(): View
    {
        $publishedPhotos = fn (Builder $query): Builder => $query->where('is_published', true);

        return view('home', [
            'albums' => Album::query()
                ->published()
                ->withCount('photos')
                ->orderBy('sort_order')
                ->orderByDesc('id')
                ->limit(6)
                ->get(),
            'latestPhotos' => Photo::query()
                ->whereHas('album', $publishedPhotos)
                ->with('album')
                ->withCount(['likes', 'comments'])
                ->latest()
                ->limit(8)
                ->get(),
            'totalAlbums' => Album::published()->count(),
            'totalPhotos' => Photo::whereHas('album', $publishedPhotos)->count(),
            'categories' => AlbumCategory::cases(),
        ]);
    }
}
