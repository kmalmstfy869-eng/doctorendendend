<?php

use App\Models\User;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register and are sent to email verification', function () {
    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'Str0ng-Passw0rd-2026',
        'password_confirmation' => 'Str0ng-Passw0rd-2026',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('verification.notice'));
    $this->assertDatabaseHas('users', ['email' => 'test@example.com', 'role' => 'user']);
});

test('registration ignores a role sent by the client', function () {
    $this->post('/register', [
        'name' => 'Sneaky User',
        'email' => 'sneaky@example.com',
        'password' => 'Str0ng-Passw0rd-2026',
        'password_confirmation' => 'Str0ng-Passw0rd-2026',
        'role' => 'admin',
    ]);

    $this->assertDatabaseHas('users', ['email' => 'sneaky@example.com', 'role' => 'user']);
    $this->assertDatabaseMissing('users', ['email' => 'sneaky@example.com', 'role' => 'admin']);
});

test('registration rejects a duplicate email', function () {
    User::factory()->create(['email' => 'taken@example.com']);

    $response = $this->post('/register', [
        'name' => 'Another User',
        'email' => 'taken@example.com',
        'password' => 'Str0ng-Passw0rd-2026',
        'password_confirmation' => 'Str0ng-Passw0rd-2026',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});