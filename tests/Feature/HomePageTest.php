<?php

use App\Enums\AlbumCategory;
use App\Models\Album;
use App\Models\Photo;

it('renders published albums and hides drafts on the home page', function () {
    $publishedAlbum = Album::factory()->create([
        'name' => 'Upacara Bendera Mingguan',
        'category' => AlbumCategory::Kegiatan,
    ]);
    Photo::factory()->count(2)->for($publishedAlbum)->create();

    $draftAlbum = Album::factory()->unpublished()->create([
        'name' => 'Album Rahasia Draft',
    ]);

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('Upacara Bendera Mingguan')
        ->assertSee('Kategori Galeri')
        ->assertDontSee('Album Rahasia Draft');
});

it('escapes album names rendered on the home page', function () {
    Album::factory()->create([
        'name' => '<script>alert("xss")</script>',
        'category' => AlbumCategory::Kegiatan,
    ]);

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('&lt;script&gt;', false)
        ->assertDontSee('<script>alert("xss")</script>', false);
});
