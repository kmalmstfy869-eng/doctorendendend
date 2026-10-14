<?php

use App\Models\ContactMessage;
use App\Models\Rating;
use App\Models\User;

use function Pest\Laravel\actingAs;

function adminTargets(): array
{
    [$doctor] = makeBookableDoctor();
    $rater = User::factory()->create(['role' => 'user']);

    $rating = Rating::create([
        'user_id' => $rater->id,
        'doctor_id' => $doctor->id,
        'rating' => 5,
        'comment' => 'original comment',
        'status' => 'approved',
    ]);

    $msg = ContactMessage::create([
        'name' => 'n',
        'email' => 'n@example.com',
        'phone' => '01012345678',
        'subject' => 's',
        'message' => 'original message text',
    ]);

    return [$rating, $msg];
}

function adminRequests($rating, $msg): array
{
    return [
        'ratings.index'   => ['get',    route('admin.ratings.index')],
        'ratings.edit'    => ['get',    route('admin.ratings.edit', $rating)],
        'ratings.update'  => ['put',    route('admin.ratings.update', $rating)],
        'ratings.destroy' => ['delete', route('admin.ratings.destroy', $rating)],
        'contact.index'   => ['get',    route('admin.contact')],
        'contact.destroy' => ['delete', route('admin.contact.destroy', $msg)],
    ];
}

it('keeps admin ratings and contact routes closed to non-admins', function (string $who) {
    [$rating, $msg] = adminTargets();

    $user = match ($who) {
        'guest' => null,
        'user' => User::factory()->create(['role' => 'user']),
        'doctor' => User::factory()->create(['role' => 'doctor']),
        'assistant' => User::factory()->create(['role' => 'assistant']),
    };

    foreach (adminRequests($rating, $msg) as $label => [$method, $url]) {
        $r = $user ? actingAs($user)->{$method}($url, ['rating' => 1, 'comment' => 'hacked']) : test()->{$method}($url, ['rating' => 1, 'comment' => 'hacked']);
        fwrite(STDOUT, "\nADMINACCESS $who $label status=" . $r->getStatusCode());
        expect($r->getStatusCode())->toBeIn([302, 403]);
    }

    expect(Rating::count())->toBe(1);
    expect(Rating::first()->comment)->toBe('original comment');
    expect(ContactMessage::count())->toBe(1);
})->with(['guest', 'user', 'doctor', 'assistant']);

it('lets an admin open the ratings index', function () {
    [$rating, $msg] = adminTargets();
    $admin = User::factory()->create(['role' => 'admin']);

    actingAs($admin)->get(route('admin.ratings.index'))->assertOk();
});