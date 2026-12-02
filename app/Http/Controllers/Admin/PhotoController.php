<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePhotosRequest;
use App\Models\Album;
use App\Models\Photo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PhotoController extends Controller
{
    public function index(Album $album): View
    {
        return view('admin.photos.index', [
            'album' => $album->load('photos'),
        ]);
    }

    public function create(Album $album): View
    {
        return view('admin.photos.create', [
            'album' => $album,
        ]);
    }

    public function store(StorePhotosRequest $request, Album $album): RedirectResponse
    {
        $titles = $request->input('titles', []);
        $captions = $request->input('captions', []);
        $lastOrder = (int) $album->photos()->max('sort_order');

        foreach ($request->file('photos') as $index => $file) {
            $album->photos()->create([
                'title' => ($titles[$index] ?? '') ?: 'Foto '.($lastOrder + $index + 1),
                'caption' => $captions[$index] ?? null,
                'path' => $file->store('photos/album-'.$album->id, 'public'),
                'sort_order' => $lastOrder + $index + 1,
            ]);
        }

        if ($album->cover_path === null) {
            $album->update(['cover_path' => $album->photos()->first()?->path]);
        }

        return redirect()->route('admin.photos.index', $album)->with('success', 'Foto berhasil diunggah.');
    }

    public function edit(Album $album, Photo $photo): View
    {
        return view('admin.photos.edit', [
            'album' => $album,
            'photo' => $photo,
        ]);
    }

    public function update(Request $request, Album $album, Photo $photo): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ]);

        $photo->update($data);

        return redirect()->route('admin.photos.index', $album)->with('success', 'Foto berhasil diperbarui.');
    }

    public function destroy(Album $album, Photo $photo): RedirectResponse
    {
        $photo->delete();

        return redirect()->route('admin.photos.index', $album)->with('success', 'Foto berhasil dihapus.');
    }
}
