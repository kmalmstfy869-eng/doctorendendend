<?php

use App\Models\User;

function pdDelete($t, $user, string $password)
{
    return $t->actingAs($user)->delete('/profile', ['password' => $password]);
}

test('profile delete works within the limit', function () {
    $user = User::factory()->create();

    pdDelete($this, $user, 'password');

    expect(User::find($user->id))->toBeNull();
});

test('profile delete is throttled after 5 wrong attempts', function () {
    $user = User::factory()->create();

    for ($i = 0; $i < 5; $i++) {
        pdDelete($this, $user, 'wrong-password');
    }

    pdDelete($this, $user, 'password');

    expect(User::find($user->id))->not->toBeNull();
});

test('profile delete counter reopens after the window', function () {
    $user = User::factory()->create();

    for ($i = 0; $i < 5; $i++) {
        pdDelete($this, $user, 'wrong-password');
    }

    $this->travel(16)->minutes();

    pdDelete($this, $user, 'password');

    expect(User::find($user->id))->toBeNull();
});