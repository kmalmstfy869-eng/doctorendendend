<?php

use App\Models\Area;
use App\Models\Doctor;
use App\Models\Plan;
use App\Models\Rating;
use App\Models\Specialties;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

use function Pest\Laravel\get;

function pdcDoctor(): Doctor
{
    $a = DB::table('areas')->insertGetId(['name' => 'A'.uniqid(), 'slug' => 'a'.uniqid()]);
    $s = DB::table('specialties')->insertGetId(['name' => 'S'.uniqid(), 'title' => 't', 'logo' => 'x', 'slug' => 's'.uniqid()]);
    $d = Doctor::create(['user_id' => User::factory()->create(['role' => 'doctor'])->id, 'area_id' => $a, 'specialty_id' => $s, 'phone' => '01000000000', 'experience' => '5', 'consultation_price' => 100, 'status' => 'approved']);
    $p = Plan::firstOrCreate(['slug' => 'free'], ['name' => 'free', 'price' => 0, 'description' => 'x', 'duration' => 30, 'features' => []]);
    Subscription::create(['doctor_id' => $d->id, 'plan_id' => $p->id, 'start_date' => now()->subDay(), 'end_date' => now()->addMonth(), 'status' => 'active', 'price' => 0]);

    return $d;
}
function pdcQueries(string $url): array
{
    get($url)->assertOk();
    DB::flushQueryLog();
    DB::enableQueryLog();
    get($url)->assertOk();

    return array_map(fn ($x) => strtolower($x['query']), DB::getQueryLog());
}
function pdcLookups(array $q): int
{
    return collect($q)->filter(fn ($s) => preg_match('/from "(specialties|areas)"/', $s) && ! str_contains($s, ' where '))->count();
}
it('home second request skips lookup and join queries', function () {
    pdcDoctor();
    $q = pdcQueries('/');
    expect(pdcLookups($q))->toBe(0);
    expect(collect($q)->filter(fn ($s) => str_contains($s, 'inner join'))->count())->toBe(0);
});
it('doctors list second request skips lookup queries', function () {
    pdcDoctor();
    expect(pdcLookups(pdcQueries('/doctors')))->toBe(0);
});
it('rating changes flush the cached home doctors', function () {
    $d = pdcDoctor();
    $f = fn () => Cache::has('public:home_doctors');
    get('/')->assertOk();
    expect($f())->toBeTrue();
    $r = Rating::create(['user_id' => User::factory()->create(['role' => 'user'])->id, 'doctor_id' => $d->id, 'rating' => 5, 'comment' => 'c', 'status' => 'approved']);
    expect($f())->toBeFalse();
    get('/')->assertOk();
    $r->update(['rating' => 1]);
    expect($f())->toBeFalse();
    get('/')->assertOk();
    $r->delete();
    expect($f())->toBeFalse();
});
it('specialty and area saves flush the lookup cache', function () {
    get('/doctors')->assertOk();
    expect(Cache::has('public:specialties') && Cache::has('public:areas'))->toBeTrue();
    Specialties::create(['name' => 'n', 'slug' => 'n', 'title' => 't', 'logo' => 'x']);
    expect(Cache::has('public:specialties'))->toBeFalse();
    Area::create(['name' => 'n', 'slug' => 'n']);
    expect(Cache::has('public:areas'))->toBeFalse();
});
