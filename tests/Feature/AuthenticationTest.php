<?php

use App\Models\User;

it('redirects guests to the login page', function () {
    $this->get(route('admin.dashboard'))
        ->assertRedirect(route('login'));
});

it('allows an administrator to log in', function () {
    $admin = User::factory()->create([
        'email' => 'admin@sekolahdwiguna.sch.id',
        'password' => 'rahasia123',
        'is_admin' => true,
    ]);

    $response = $this->post(route('login'), [
        'email' => $admin->email,
        'password' => 'rahasia123',
    ]);

    $response->assertRedirect(route('admin.dashboard'));
    $this->assertAuthenticatedAs($admin);
});

it('redirects non administrator users to the home page with a notice', function () {
    $user = User::factory()->create([
        'email' => 'warga@sekolahdwiguna.sch.id',
        'password' => 'rahasia123',
        'is_admin' => false,
    ]);

    $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'rahasia123',
    ])->assertRedirect(route('home'))
        ->assertSessionHas('status', 'Anda masuk sebagai anggota. Panel admin hanya untuk administrator sekolah.');

    $this->assertAuthenticatedAs($user);
});

it('rejects incorrect credentials', function () {
    $admin = User::factory()->create([
        'email' => 'admin@sekolahdwiguna.sch.id',
        'password' => 'rahasia123',
        'is_admin' => true,
    ]);

    $this->post(route('login'), [
        'email' => $admin->email,
        'password' => 'salah',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('forbids non administrator users from accessing the admin area', function () {
    $user = User::factory()->create(['is_admin' => false]);

    $this->actingAs($user)
        ->get(route('admin.dashboard'))
        ->assertForbidden();
});

it('logs out authenticated users', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin)
        ->post(route('logout'))
        ->assertRedirect(route('home'));

    $this->assertGuest();
});
