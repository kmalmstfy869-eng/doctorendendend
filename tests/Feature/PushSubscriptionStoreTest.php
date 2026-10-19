<?php

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Support\Facades\DB;

function pushDoc(): User
{
    $u = User::factory()->create(['role' => 'doctor', 'email_verified_at' => now()]);
    $s = uniqid('p', true);
    $a = DB::table('areas')->insertGetId(['name' => $s, 'slug' => $s]);
    $sp = DB::table('specialties')->insertGetId(['name' => $s, 'title' => $s, 'logo' => 'x.png', 'slug' => $s]);
    Doctor::create(['user_id' => $u->id, 'area_id' => $a, 'specialty_id' => $sp, 'phone' => '01000000000', 'experience' => '10', 'consultation_price' => 100, 'status' => 'approved']);

    return $u;
}

function pushBody(array $over = []): array
{
    return array_merge(['endpoint' => 'https://push.example.test/ep1', 'keys' => ['p256dh' => 'k', 'auth' => 'a']], $over);
}

test('invalid contentEncoding is rejected with 422 not 500', function () {
    $this->actingAs(pushDoc())->postJson(route('doctor.push-subscription.store'), pushBody(['contentEncoding' => 'bogus']))->assertStatus(422);
});

test('non https or oversized endpoint is rejected', function () {
    $u = pushDoc();
    $this->actingAs($u)->postJson(route('doctor.push-subscription.store'), pushBody(['endpoint' => 'http://push.example.test/x']))->assertStatus(422);
    $this->actingAs($u)->postJson(route('doctor.push-subscription.store'), pushBody(['endpoint' => 'https://push.example.test/'.str_repeat('a', 1100)]))->assertStatus(422);
    expect(DB::table('push_subscriptions')->count())->toBe(0);
});

test('endpoint owned by another user is re-bound instead of 500', function () {
    $u1 = pushDoc();
    $u2 = pushDoc();
    $this->actingAs($u1)->postJson(route('doctor.push-subscription.store'), pushBody())->assertOk();
    $this->actingAs($u2)->postJson(route('doctor.push-subscription.store'), pushBody())->assertOk();
    $rows = DB::table('push_subscriptions')->where('endpoint', 'https://push.example.test/ep1')->get();
    expect($rows)->toHaveCount(1);
    expect((int) $rows[0]->subscribable_id)->toBe($u2->id);
});
