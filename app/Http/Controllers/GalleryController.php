<?php

namespace App\Http\Controllers;

use App\Enums\AlbumCategory;
use App\Models\Album;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $category = AlbumCategory::tryFrom($request->string('kategori')->toString());
        $search = trim($request->string('q')->toString());

        $albums = Album::query()
            ->published()
            ->withCount('photos')
            ->when($category !== null, fn (Builder $query): Builder => $query->where('category', $category->value))
            ->when($search !== '', function (Builder $query) use ($search): Builder {
                return $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('gallery.index', [
            'albums' => $albums,
            'categories' => AlbumCategory::cases(),
            'categoryCounts' => Album::published()
                ->selectRaw('category, count(*) as total')
                ->groupBy('category')
                ->pluck('total', 'category'),
            'activeCategory' => $category,
            'search' => $search,
        ]);
    }

    public function show(Album $album): View
    {
        abort_unless($album->is_published, 404);

        $album->load(['photos' => fn ($query) => $query->withCount(['likes', 'comments'])]);

        return view('gallery.show', [
            'album' => $album,
            'relatedAlbums' => Album::query()
                ->published()
                ->whereKeyNot($album->id)
                ->withCount('photos')
                ->inRandomOrder()
                ->limit(3)
                ->get(),
        ]);
    }
}
