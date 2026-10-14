<?php

use App\Models\User;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route;

function uenUri(string $action): string
{
    foreach (Route::getRoutes()->getRoutes() as $r) {
        if (str_contains($r->getActionName(), $action) && in_array('POST', $r->methods(), true)) {
            return '/' . ltrim($r->uri(), '/');
        }
    }
    throw new RuntimeException("route not found: $action");
}

test('uen forgot password gives the same answer for unknown email', function () {
    Notification::fake();
    $this->post(uenUri('PasswordResetLinkController@store'), ['email' => 'nobody@example.com'])
        ->assertSessionHasNoErrors()
        ->assertSessionHas('status');
});

test('uen forgot password does not reveal throttle for an existing email', function () {
    Notification::fake();
    $u = User::factory()->create(['email_verified_at' => now()]);
    $uri = uenUri('PasswordResetLinkController@store');
    $this->post($uri, ['email' => $u->email])->assertSessionHasNoErrors();
    $this->post($uri, ['email' => $u->email])->assertSessionHasNoErrors()->assertSessionHas('status');
});

test('uen reset password gives the same error for unknown email and bad token', function () {
    $u = User::factory()->create(['email_verified_at' => now()]);
    $uri = uenUri('NewPasswordController@store');
    $body = fn ($email) => ['token' => 'bad', 'email' => $email, 'password' => 'Abcdefgh12', 'password_confirmation' => 'Abcdefgh12'];
    $this->post($uri, $body('nobody@example.com'))->assertSessionHasErrors('email');
    $a = session('errors')->first('email');
    $this->post($uri, $body($u->email))->assertSessionHasErrors('email');
    $b = session('errors')->first('email');
    expect($a)->toBe($b);
});