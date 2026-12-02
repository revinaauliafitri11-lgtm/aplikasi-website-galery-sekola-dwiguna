<?php

use App\Models\Album;
use App\Models\Photo;
use App\Models\User;
use Illuminate\Support\Str;

it('lets a guest like and unlike a photo once per browser', function () {
    $album = Album::factory()->create();
    $photo = Photo::factory()->for($album)->create();
    $visitorId = Str::uuid()->toString();

    $this->withCookie('gallery_visitor', $visitorId)
        ->post(route('photos.like', $photo))
        ->assertRedirect();

    expect($photo->likes()->count())->toBe(1)
        ->and($photo->likedBy($visitorId))->toBeTrue();

    $this->withCookie('gallery_visitor', $visitorId)
        ->post(route('photos.like', $photo))
        ->assertRedirect();

    expect($photo->likes()->count())->toBe(0)
        ->and($photo->likedBy($visitorId))->toBeFalse();
});

it('shows like and comment counts on the album page', function () {
    $album = Album::factory()->create();
    $photo = Photo::factory()->for($album)->create();
    $photo->likes()->create(['visitor_id' => Str::uuid()->toString()]);
    $photo->comments()->create([
        'user_id' => User::factory()->create()->id,
        'author_name' => 'Warga Sekolah',
        'body' => 'Kegiatan yang sangat seru!',
    ]);

    $this->get(route('gallery.show', $album))
        ->assertOk()
        ->assertSee('1 suka')
        ->assertSee('1 komentar');
});

it('lets a guest comment without logging in', function () {
    $photo = Photo::factory()->for(Album::factory())->create([
        'title' => 'Upacara Sekolah',
    ]);

    $this->post(route('photos.comment', $photo), [
        'name' => 'Bapak Ahmad',
        'body' => 'Foto yang bagus sekali.',
    ])->assertRedirect();

    expect($photo->comments()->count())->toBe(1);

    $this->get(route('photos.show', $photo))
        ->assertOk()
        ->assertSee('Bapak Ahmad')
        ->assertSee('Foto yang bagus sekali.');

    expect($photo->comments()->first()->user_id)->toBeNull();
});

it('requires a name from guest commenters', function () {
    $photo = Photo::factory()->for(Album::factory())->create();

    $this->post(route('photos.comment', $photo), ['body' => 'Komentar tanpa nama.'])
        ->assertSessionHasErrors('name');

    expect($photo->comments()->count())->toBe(0);
});

it('allows an authenticated user to comment and displays the comment', function () {
    $user = User::factory()->create(['name' => 'Siti Rahma']);
    $photo = Photo::factory()->for(Album::factory())->create([
        'title' => 'Upacara Sekolah',
    ]);

    $this->actingAs($user)
        ->post(route('photos.comment', $photo), ['body' => 'Bangga dengan para siswa Sekolah Dwiguna!'])
        ->assertRedirect();

    expect($photo->comments()->count())->toBe(1);

    $this->actingAs($user)
        ->get(route('photos.show', $photo))
        ->assertOk()
        ->assertSee('Upacara Sekolah')
        ->assertSee('Siti Rahma')
        ->assertSee('Bangga dengan para siswa Sekolah Dwiguna!');
});

it('validates comment length', function () {
    $user = User::factory()->create();
    $photo = Photo::factory()->for(Album::factory())->create();

    $this->actingAs($user)
        ->post(route('photos.comment', $photo), ['body' => 'Hi'])
        ->assertSessionHasErrors('body');

    expect($photo->comments()->count())->toBe(0);
});

it('hides photos from unpublished albums', function () {
    $photo = Photo::factory()->for(Album::factory()->unpublished())->create();

    $this->get(route('photos.show', $photo))->assertNotFound();
    $this->post(route('photos.like', $photo))->assertNotFound();
    $this->actingAs(User::factory()->create())
        ->post(route('photos.comment', $photo), ['body' => 'Komentar untuk foto terbit.'])
        ->assertNotFound();
});

it('registers a regular account and returns to the intended photo', function () {
    $photo = Photo::factory()->for(Album::factory())->create();

    $this->get(route('register', ['redirect' => route('photos.show', $photo)]));

    $response = $this->post(route('register'), [
        'name' => 'Orang Tua Siswa',
        'email' => 'orangtua@example.com',
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
    ]);

    $response->assertRedirect(route('photos.show', $photo));
    $this->assertAuthenticated();

    $user = User::where('email', 'orangtua@example.com')->firstOrFail();
    expect($user->is_admin)->toBeFalse();
});
