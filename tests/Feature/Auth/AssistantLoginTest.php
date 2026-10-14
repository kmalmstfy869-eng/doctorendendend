<?php

use App\Models\User;

test('assistant without assistant record is logged out with a clear message', function () {
    $user = User::factory()->create(['role' => 'assistant']);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('login'));
    $this->assertGuest();

    expect(session('error'))->not->toBeEmpty();
    expect(session('error'))->not->toContain('أوقف');
});