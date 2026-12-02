<?php

use App\Enums\AlbumCategory;
use App\Models\Album;
use App\Models\Photo;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('creates an album with an automatically generated slug', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $response = $this->actingAs($admin)->post(route('admin.albums.store'), [
        'name' => 'Kegiatan Pramuka Sekolah',
        'category' => AlbumCategory::Ekstrakurikuler->value,
        'description' => 'Dokumentasi kegiatan pramuka.',
        'is_published' => '1',
    ]);

    $response->assertRedirect(route('admin.albums.index'));
    $this->assertDatabaseHas('albums', [
        'name' => 'Kegiatan Pramuka Sekolah',
        'slug' => 'kegiatan-pramuka-sekolah',
        'category' => AlbumCategory::Ekstrakurikuler->value,
    ]);
});

it('rejects an album without a name', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin)->post(route('admin.albums.store'), [
        'category' => AlbumCategory::Kegiatan->value,
    ])->assertSessionHasErrors('name');

    $this->assertDatabaseCount('albums', 0);
});

it('uploads multiple photos into an album', function () {
    Storage::fake('public');

    $admin = User::factory()->create(['is_admin' => true]);
    $album = Album::factory()->create();

    $response = $this->actingAs($admin)->post(route('admin.photos.store', $album), [
        'photos' => [
            UploadedFile::fake()->image('kegiatan-satu.jpg'),
            UploadedFile::fake()->image('kegiatan-dua.jpg'),
        ],
        'titles' => ['Kegiatan Satu', 'Kegiatan Dua'],
    ]);

    $response->assertRedirect(route('admin.photos.index', $album));
    $this->assertDatabaseCount('photos', 2);
    $this->assertDatabaseHas('photos', ['album_id' => $album->id, 'title' => 'Kegiatan Satu']);

    $photo = Photo::firstOrFail();
    Storage::disk('public')->assertExists($photo->path);
});

it('rejects a photo upload without files', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $album = Album::factory()->create();

    $this->actingAs($admin)->post(route('admin.photos.store', $album), [])
        ->assertSessionHasErrors('photos');

    $this->assertDatabaseCount('photos', 0);
});

it('deletes an album together with its photos', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $album = Album::factory()->create();
    $photo = Photo::factory()->for($album)->create();

    $this->actingAs($admin)->delete(route('admin.albums.destroy', $album))
        ->assertRedirect(route('admin.albums.index'));

    $this->assertModelMissing($album);
    $this->assertModelMissing($photo);
});
