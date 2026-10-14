<?php

use App\Models\User;
use Illuminate\Support\Facades\URL;

use function Pest\Laravel\get;

function pendingUser(string $pending = 'new@example.com', int $minutesAgo = 5): User
{
    $u = User::factory()->create(['role' => 'user', 'email' => 'old@example.com']);
    $u->forceFill([
        'pending_email' => $pending,
        'pending_email_requested_at' => now()->subMinutes($minutesAgo),
    ])->save();

    return $u->fresh();
}

function changeUrl(User $u, ?string $hash = null): string
{
    return URL::temporarySignedRoute('email.change.verify', now()->addHour(), [
        'id' => $u->id,
        'hash' => $hash ?? sha1((string) $u->pending_email),
    ]);
}

it('confirms a valid signed email change link', function () {
    $u = pendingUser();

    get(changeUrl($u))->assertSessionHas('success');

    $u->refresh();
    expect($u->email)->toBe('new@example.com');
    expect($u->pending_email)->toBeNull();
    expect($u->email_verified_at)->not->toBeNull();
});

it('rejects an unsigned email change link', function () {
    $u = pendingUser();

    get(route('email.change.verify', ['id' => $u->id, 'hash' => sha1('new@example.com')], false))->assertForbidden();

    expect($u->fresh()->email)->toBe('old@example.com');
});

it('rejects a signed link with a wrong hash', function () {
    $u = pendingUser();

    get(changeUrl($u, sha1('attacker@example.com')))->assertSessionHas('error');

    expect($u->fresh()->email)->toBe('old@example.com');
});

it('rejects an expired pending email', function () {
    $u = pendingUser('new@example.com', 61);

    get(changeUrl($u))->assertSessionHas('error');

    expect($u->fresh()->email)->toBe('old@example.com');
});

it('refuses an email that another user already owns and clears the pending', function () {
    User::factory()->create(['email' => 'new@example.com']);
    $u = pendingUser('new@example.com');

    get(changeUrl($u))->assertSessionHas('error');

    $u->refresh();
    expect($u->email)->toBe('old@example.com');
    expect($u->pending_email)->toBeNull();
});

it('does not touch another user when a link is used', function () {
    $victim = User::factory()->create(['role' => 'user', 'email' => 'victim@example.com']);
    $u = pendingUser();

    get(changeUrl($u));

    expect($victim->fresh()->email)->toBe('victim@example.com');
});