<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AlbumCategory;
use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Photo;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalAlbums' => Album::count(),
            'totalPhotos' => Photo::count(),
            'publishedAlbums' => Album::published()->count(),
            'categories' => AlbumCategory::cases(),
            'recentAlbums' => Album::withCount('photos')->latest()->limit(5)->get(),
        ]);
    }
}
