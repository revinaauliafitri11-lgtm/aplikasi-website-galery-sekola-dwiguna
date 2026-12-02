<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PhotoController extends Controller
{
    public function show(Photo $photo): View
    {
        abort_unless($photo->album?->is_published, 404);

        $photo->load('album')->loadCount(['likes', 'comments']);

        return view('photos.show', [
            'photo' => $photo,
            'liked' => $photo->likedBy($this->visitorId(request())),
            'relatedPhotos' => $photo->album->photos()
                ->whereKeyNot($photo->id)
                ->withCount(['likes', 'comments'])
                ->limit(6)
                ->get(),
        ]);
    }

    public function toggleLike(Photo $photo, Request $request): RedirectResponse
    {
        abort_unless($photo->album?->is_published, 404);

        $visitorId = $this->visitorId($request);
        $like = $photo->likes()->where('visitor_id', $visitorId)->first();

        if ($like) {
            $like->delete();

            return back()->with('status', 'Suka dibatalkan.');
        }

        $photo->likes()->create([
            'visitor_id' => $visitorId,
            'ip_address' => $request->ip(),
        ]);

        return back()->with('status', 'Terima kasih, foto ini Anda sukai!');
    }

    public function comment(Photo $photo, Request $request): RedirectResponse
    {
        abort_unless($photo->album?->is_published, 404);

        $authenticatedName = Auth::user()?->name;

        $rules = [
            'body' => ['required', 'string', 'min:3', 'max:1000'],
        ];

        if ($authenticatedName === null) {
            $rules['name'] = ['required', 'string', 'max:100'];
        }

        $validated = $request->validate($rules, [
            'name.required' => 'Nama Anda wajib diisi.',
            'name.max' => 'Nama maksimal 100 karakter.',
            'body.required' => 'Tulis komentar Anda terlebih dahulu.',
            'body.min' => 'Komentar terlalu pendek.',
            'body.max' => 'Komentar maksimal 1000 karakter.',
        ]);

        $photo->comments()->create([
            'user_id' => Auth::id(),
            'author_name' => trim($authenticatedName ?? $validated['name']),
            'body' => $validated['body'],
        ]);

        return back()->with('status', 'Komentar Anda berhasil dikirim.');
    }

    private function visitorId(Request $request): string
    {
        $visitorId = $request->attributes->get('visitor_id');

        return is_string($visitorId) && $visitorId !== '' ? $visitorId : Str::uuid()->toString();
    }
}
