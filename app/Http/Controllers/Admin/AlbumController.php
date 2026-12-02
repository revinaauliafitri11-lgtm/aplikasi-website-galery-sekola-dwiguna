<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AlbumCategory;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAlbumRequest;
use App\Http\Requests\Admin\UpdateAlbumRequest;
use App\Models\Album;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AlbumController extends Controller
{
    public function index(): View
    {
        return view('admin.albums.index', [
            'albums' => Album::withCount('photos')
                ->orderBy('sort_order')
                ->orderByDesc('id')
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.albums.create', [
            'album' => new Album,
            'categories' => AlbumCategory::options(),
        ]);
    }

    public function store(StoreAlbumRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['cover']);
        $data['slug'] = $this->resolveSlug($data['name'], $data['slug'] ?? null);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('cover')) {
            $data['cover_path'] = $request->file('cover')->store('photos/covers', 'public');
        }

        Album::create($data);

        return redirect()->route('admin.albums.index')->with('success', 'Album berhasil ditambahkan.');
    }

    public function edit(Album $album): View
    {
        return view('admin.albums.edit', [
            'album' => $album,
            'categories' => AlbumCategory::options(),
        ]);
    }

    public function update(UpdateAlbumRequest $request, Album $album): RedirectResponse
    {
        $data = $request->safe()->except(['cover']);
        $data['slug'] = $this->resolveSlug($data['name'], $data['slug'] ?? null, $album);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('cover')) {
            if ($album->cover_path !== null && str_starts_with($album->cover_path, 'photos/')) {
                Storage::disk('public')->delete($album->cover_path);
            }

            $data['cover_path'] = $request->file('cover')->store('photos/covers', 'public');
        }

        $album->update($data);

        return redirect()->route('admin.albums.index')->with('success', 'Album berhasil diperbarui.');
    }

    public function destroy(Album $album): RedirectResponse
    {
        DB::transaction(function () use ($album): void {
            $album->photos()->get()->each->delete();
            $album->delete();
        });

        return redirect()->route('admin.albums.index')->with('success', 'Album beserta fotonya berhasil dihapus.');
    }

    private function resolveSlug(string $name, ?string $slug, ?Album $album = null): string
    {
        $baseSlug = Str::slug($slug ?: $name) ?: 'album';
        $candidate = $baseSlug;
        $suffix = 2;

        while (Album::where('slug', $candidate)->when($album !== null, fn ($query) => $query->whereKeyNot($album->id))->exists()) {
            $candidate = "{$baseSlug}-{$suffix}";
            $suffix++;
        }

        return $candidate;
    }
}
