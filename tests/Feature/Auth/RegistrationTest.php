<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Str;

test('the public registration screen is disabled without an invitation', function () {
    $this->get('/register')->assertForbidden();
});

test('an invited user can complete their registration', function () {
    $role = Role::firstOrCreate(['nom' => 'bibliothecaire']);
    $invite = User::factory()->create([
        'email' => 'invite@eneam.bj',
        'password' => null,
        'invitation_token' => Str::random(64),
    ]);
    $invite->roles()->attach($role);

    $this->get('/register?token='.$invite->invitation_token)
        ->assertOk();

    $response = $this->post('/register', [
        'token' => $invite->invitation_token,
        'name' => 'Test',
        'prenom' => 'User',
        'password' => 'Password@1234',
        'password_confirmation' => 'Password@1234',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('admin.dashboard', absolute: false));

    $invite->refresh();

    expect($invite->invitation_token)->toBeNull()
        ->and($invite->name)->toBe('TEST')
        ->and($invite->prenom)->toBe('User');
});
