<?php

use App\Models\User;

function arlAdmin(): User
{
    return User::factory()->create(['role' => 'admin']);
}

function arlHit($t, User $user, string $method, string $uri, int $times): array
{
    $codes = [];
    for ($i = 0; $i < $times; $i++) {
        $codes[] = $t->actingAs($user)->call($method, $uri)->getStatusCode();
    }

    return $codes;
}

test('admin writes allow 60 per minute then throttle, and reopen after the window', function () {
    $admin = arlAdmin();

    expect(arlHit($this, $admin, 'POST', '/admin/areas', 60))->each->not->toBe(429);
    expect(arlHit($this, $admin, 'POST', '/admin/areas', 1))->toBe([429]);

    $this->travel(2)->minutes();

    expect(arlHit($this, $admin, 'POST', '/admin/areas', 1))->not->toBe([429]);
});

test('admin deletes allow 20 per minute then throttle, and reopen after the window', function () {
    $admin = arlAdmin();

    expect(arlHit($this, $admin, 'DELETE', '/admin/areas/999999', 20))->each->not->toBe(429);
    expect(arlHit($this, $admin, 'DELETE', '/admin/areas/999999', 1))->toBe([429]);

    $this->travel(2)->minutes();

    expect(arlHit($this, $admin, 'DELETE', '/admin/areas/999999', 1))->not->toBe([429]);
});

test('admin money and subscription writes allow 30 per minute then throttle, and reopen after the window', function () {
    $admin = arlAdmin();

    expect(arlHit($this, $admin, 'POST', '/admin/finance', 30))->each->not->toBe(429);
    expect(arlHit($this, $admin, 'POST', '/admin/finance', 1))->toBe([429]);

    $this->travel(2)->minutes();

    expect(arlHit($this, $admin, 'POST', '/admin/finance', 1))->not->toBe([429]);
});

test('admin GET requests are not throttled by the write limiter', function () {
    $admin = arlAdmin();

    expect(arlHit($this, $admin, 'GET', '/admin/dashboard', 70))->each->not->toBe(429);
});