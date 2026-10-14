<?php

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Support\Facades\DB;

function rlmDoctorUser(): User
{
    $user = User::factory()->create(['role' => 'doctor']);
    $areaId = DB::table('areas')->insertGetId(['name' => 'a1', 'slug' => 'a1']);
    $specId = DB::table('specialties')->insertGetId(['name' => 's1', 'title' => 's1', 'logo' => 'x.png', 'slug' => 's1']);

    Doctor::create([
        'user_id' => $user->id,
        'area_id' => $areaId,
        'specialty_id' => $specId,
        'phone' => '01000000000',
        'experience' => '10',
        'consultation_price' => 100,
        'status' => 'approved',
    ]);

    return $user;
}

function rlmHit($t, int $times, callable $fire): array
{
    $codes = [];
    for ($i = 0; $i < $times; $i++) {
        $codes[] = $fire($t)->getStatusCode();
    }

    return $codes;
}

// ---------- ratings: 10 / ساعة ----------

test('ratings allows 10 requests then throttles, and reopens after the window', function () {
    $fire = fn ($t) => $t->post('/ratings', ['doctor_id' => 999999, 'rating' => 5, 'comment' => 'x']);

    expect(rlmHit($this, 10, $fire))->each->not->toBe(429);
    expect($fire($this)->getStatusCode())->toBe(429);

    $this->travel(61)->minutes();

    expect($fire($this)->getStatusCode())->not->toBe(429);
});

// ---------- favorites: 30 / دقيقة ----------

test('favorites allows 30 requests then throttles, and reopens after the window', function () {
    $fire = fn ($t) => $t->post('/doctors/999999/favorite');

    expect(rlmHit($this, 30, $fire))->each->not->toBe(429);
    expect($fire($this)->getStatusCode())->toBe(429);

    $this->travel(2)->minutes();

    expect($fire($this)->getStatusCode())->not->toBe(429);
});

// ---------- push-subscription: 30 / دقيقة لكل المسارات ----------

test('push subscription allows 30 requests then throttles, and reopens after the window', function () {
    $user = rlmDoctorUser();
    $fire = fn ($t) => $t->actingAs($user)->postJson(route('doctor.push-subscription.status'), ['endpoint' => 'https://example.test/ep']);

    $codes = rlmHit($this, 30, $fire);
    expect($codes)->each->toBe(200);
    expect($fire($this)->getStatusCode())->toBe(429);

    $this->travel(2)->minutes();

    expect($fire($this)->getStatusCode())->toBe(200);
});