<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules;

const PP_STRONG = 'Str0ng-Passw0rd-2026';

function ppResetPayload(string $token, string $email, string $password): array
{
    return [
        'token' => $token,
        'email' => $email,
        'password' => $password,
        'password_confirmation' => $password,
    ];
}

// ---------- القاعدة المركزية (register / reset / update / join كلهم بيستخدموها) ----------

test('Password::defaults rejects weak passwords', function (string $weak) {
    $v = Validator::make(
        ['password' => $weak],
        ['password' => ['required', Rules\Password::defaults()]]
    );

    expect($v->fails())->toBeTrue();
})->with([
    '8 chars only' => 'Short1Aa',
    'no uppercase' => 'alllowercase123',
    'no number' => 'NoNumbersHereAtAll',
    'no lowercase' => 'ALLUPPERCASE123',
    'too short' => 'Ab1',
]);

test('Password::defaults accepts strong password', function () {
    $v = Validator::make(
        ['password' => PP_STRONG],
        ['password' => ['required', Rules\Password::defaults()]]
    );

    expect($v->fails())->toBeFalse();
});

// ---------- reset-password: سياسة الباسورد ----------

test('reset password rejects weak password', function () {
    $user = User::factory()->create();
    $token = Password::createToken($user);

    $this->post(route('password.store'), ppResetPayload($token, $user->email, 'weakpass'));

    expect(Hash::check('weakpass', $user->fresh()->password))->toBeFalse();
    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
});

test('reset password accepts strong password', function () {
    $user = User::factory()->create();
    $token = Password::createToken($user);

    $this->post(route('password.store'), ppResetPayload($token, $user->email, PP_STRONG));

    expect(Hash::check(PP_STRONG, $user->fresh()->password))->toBeTrue();
});

// ---------- password update (PUT /password): نفس القاعدة ----------

test('password update rejects weak password', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->from('/profile')->put(route('password.update'), [
        'current_password' => 'password',
        'password' => 'weakpass',
        'password_confirmation' => 'weakpass',
    ]);

    expect(Hash::check('weakpass', $user->fresh()->password))->toBeFalse();
    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
});

// ---------- reset-password: rate limit ----------

test('reset password is throttled per IP after 5 attempts', function () {
    $user = User::factory()->create();
    $token = Password::createToken($user);

    // 5 محاولات بتوكن غلط من نفس الـ IP
    for ($i = 0; $i < 5; $i++) {
        $this->post(route('password.store'), ppResetPayload('bad-token-'.$i, $user->email, PP_STRONG));
    }

    // المحاولة السادسة بتوكن صحيح لازم تتمنع ومايتغيرش الباسورد
    $this->post(route('password.store'), ppResetPayload($token, $user->email, PP_STRONG));

    expect(Hash::check(PP_STRONG, $user->fresh()->password))->toBeFalse();
});

test('reset password is throttled per email across different IPs', function () {
    $user = User::factory()->create();
    $token = Password::createToken($user);

    // 10 محاولات من 10 IPs مختلفة على نفس الإيميل
    for ($i = 1; $i <= 10; $i++) {
        $this->withServerVariables(['REMOTE_ADDR' => '10.20.30.'.$i])
            ->post(route('password.store'), ppResetPayload('bad-token-'.$i, $user->email, PP_STRONG));
    }

    // المحاولة 11 من IP جديد بتوكن صحيح لازم تتمنع
    $this->withServerVariables(['REMOTE_ADDR' => '10.20.30.99'])
        ->post(route('password.store'), ppResetPayload($token, $user->email, PP_STRONG));

    expect(Hash::check(PP_STRONG, $user->fresh()->password))->toBeFalse();
});

test('reset password throttle shows friendly error message', function () {
    $user = User::factory()->create();

    for ($i = 0; $i < 5; $i++) {
        $this->post(route('password.store'), ppResetPayload('bad-token-'.$i, $user->email, PP_STRONG));
    }

    $this->post(route('password.store'), ppResetPayload('bad-token-x', $user->email, PP_STRONG))
        ->assertRedirect()
        ->assertSessionHas('error');
});