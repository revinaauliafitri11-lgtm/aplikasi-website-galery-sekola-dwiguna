<?php

use App\Enums\AlbumCategory;
use App\Models\Album;
use App\Models\Photo;

it('filters albums by the requested category', function () {
    Album::factory()->create([
        'name' => 'Lomba Cerdas Cermat',
        'category' => AlbumCategory::Prestasi,
    ]);
    Album::factory()->create([
        'name' => 'Kebun Sekolah',
        'category' => AlbumCategory::Lingkungan,
    ]);

    $response = $this->get(route('gallery.index', ['kategori' => AlbumCategory::Prestasi->value]));

    $response->assertOk()
        ->assertSee('Lomba Cerdas Cermat')
        ->assertDontSee('Kebun Sekolah');
});

it('searches albums by name', function () {
    Album::factory()->create(['name' => 'Pentas Seni Budaya']);
    Album::factory()->create(['name' => 'Latihan Pramuka']);

    $response = $this->get(route('gallery.index', ['q' => 'Seni']));

    $response->assertOk()
        ->assertSee('Pentas Seni Budaya')
        ->assertDontSee('Latihan Pramuka');
});

it('shows an album together with its photos', function () {
    $album = Album::factory()->create(['name' => 'Hari Olahraga']);
    $photos = Photo::factory()->count(2)->for($album)->create([
        'title' => 'Lomba Lari 100 Meter',
    ]);

    $response = $this->get(route('gallery.show', $album));

    $response->assertOk()
        ->assertSee('Hari Olahraga')
        ->assertSee('Lomba Lari 100 Meter')
        ->assertSee($photos->first()->url());
});

it('returns 404 when an unpublished album is requested', function () {
    $album = Album::factory()->unpublished()->create();

    $this->get(route('gallery.show', $album))->assertNotFound();
});
