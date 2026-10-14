<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

const PC_NEW = 'Str0ng-Passw0rd-2026';

function pcUpdate($t, $user, string $current)
{
    return $t->actingAs($user)->put(route('password.update'), [
        'current_password' => $current,
        'password' => PC_NEW,
        'password_confirmation' => PC_NEW,
    ]);
}

function pcConfirm($t, $user, string $password)
{
    return $t->actingAs($user)->post('/confirm-password', ['password' => $password]);
}

test('password update works within the limit', function () {
    $user = User::factory()->create();

    pcUpdate($this, $user, 'password');

    expect(Hash::check(PC_NEW, $user->fresh()->password))->toBeTrue();
});

test('password update is throttled after 5 attempts', function () {
    $user = User::factory()->create();

    for ($i = 0; $i < 5; $i++) {
        pcUpdate($this, $user, 'wrong-password');
    }

    pcUpdate($this, $user, 'password');

    expect(Hash::check(PC_NEW, $user->fresh()->password))->toBeFalse();
});

test('password update counter reopens after the window', function () {
    $user = User::factory()->create();

    for ($i = 0; $i < 5; $i++) {
        pcUpdate($this, $user, 'wrong-password');
    }

    $this->travel(16)->minutes();

    pcUpdate($this, $user, 'password');

    expect(Hash::check(PC_NEW, $user->fresh()->password))->toBeTrue();
});

test('confirm password works within the limit', function () {
    $user = User::factory()->create();

    pcConfirm($this, $user, 'password')->assertSessionHas('auth.password_confirmed_at');
});

test('confirm password is throttled after 5 attempts', function () {
    $user = User::factory()->create();

    for ($i = 0; $i < 5; $i++) {
        pcConfirm($this, $user, 'wrong-password');
    }

    pcConfirm($this, $user, 'password')->assertSessionMissing('auth.password_confirmed_at');
});

test('confirm password counter reopens after the window', function () {
    $user = User::factory()->create();

    for ($i = 0; $i < 5; $i++) {
        pcConfirm($this, $user, 'wrong-password');
    }

    $this->travel(16)->minutes();

    pcConfirm($this, $user, 'password')->assertSessionHas('auth.password_confirmed_at');
});