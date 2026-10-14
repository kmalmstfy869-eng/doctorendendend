<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

function ssUri(string $action, string $method): string
{
    foreach (Route::getRoutes()->getRoutes() as $r) {
        if (str_contains($r->getActionName(), $action) && in_array($method, $r->methods(), true)) {
            return '/' . ltrim($r->uri(), '/');
        }
    }
    throw new RuntimeException("route not found: $action");
}

test('ss web session is dropped after password change elsewhere', function () {
    $u = User::factory()->create(['email_verified_at' => now(), 'role' => 'user', 'password' => Hash::make('OldPassw0rd1')]);
    $this->actingAs($u)->get(route('profile'));
    $u->forceFill(['password' => Hash::make('Changed0ther1')])->save();
    $this->get(route('profile'))->assertRedirect(route('login'));
});

test('ss password update keeps current device session hash in sync', function () {
    $u = User::factory()->create(['email_verified_at' => now(), 'role' => 'user', 'password' => Hash::make('OldPassw0rd1')]);
    $this->actingAs($u)->put(ssUri('PasswordController@update', 'PUT'), [
        'current_password' => 'OldPassw0rd1',
        'password' => 'NewPassw0rd1',
        'password_confirmation' => 'NewPassw0rd1',
    ])->assertSessionHasNoErrors();
    $expected = app('auth')->guard('web')->hashPasswordForCookie($u->fresh()->getAuthPassword());
    expect(session('password_hash_web'))->toBe($expected);
});