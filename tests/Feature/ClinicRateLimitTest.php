<?php

use App\Models\User;

function crlUser(): User
{
    return User::factory()->create(['role' => 'user']);
}

function crlHit($t, User $user, string $method, string $uri, int $times): array
{
    $codes = [];
    for ($i = 0; $i < $times; $i++) {
        $codes[] = $t->actingAs($user)->call($method, $uri)->getStatusCode();
    }

    return $codes;
}

test('clinic writes allow 120 per minute then throttle, and reopen after the window', function () {
    $user = crlUser();

    expect(crlHit($this, $user, 'POST', '/clinic/payments', 120))->each->not->toBe(429);
    expect(crlHit($this, $user, 'POST', '/clinic/payments', 1))->toBe([429]);

    $this->travel(2)->minutes();

    expect(crlHit($this, $user, 'POST', '/clinic/payments', 1))->not->toBe([429]);
});

test('clinic file uploads allow 10 per minute across both upload routes', function () {
    $user = crlUser();

    expect(crlHit($this, $user, 'POST', '/clinic/files', 5))->each->not->toBe(429);
    expect(crlHit($this, $user, 'POST', '/clinic/patients/1/files', 5))->each->not->toBe(429);
    expect(crlHit($this, $user, 'POST', '/clinic/files', 1))->toBe([429]);

    $this->travel(2)->minutes();

    expect(crlHit($this, $user, 'POST', '/clinic/files', 1))->not->toBe([429]);
});

test('adding assistants allows 10 per hour then throttles, and reopens after the window', function () {
    $user = crlUser();

    expect(crlHit($this, $user, 'POST', '/clinic/assistants', 10))->each->not->toBe(429);
    expect(crlHit($this, $user, 'POST', '/clinic/assistants', 1))->toBe([429]);

    $this->travel(61)->minutes();

    expect(crlHit($this, $user, 'POST', '/clinic/assistants', 1))->not->toBe([429]);
});

test('clinic GET requests are not throttled by the write limiter', function () {
    $user = crlUser();

    expect(crlHit($this, $user, 'GET', '/clinic/dashboard', 130))->each->not->toBe(429);
});