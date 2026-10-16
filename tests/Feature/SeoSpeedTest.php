<?php

use App\Models\Doctor;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\DB;

use function Pest\Laravel\get;

function spdDoctor(string $name, int $areaId, int $specId): Doctor
{
    $u = User::factory()->create(['name' => $name, 'role' => 'doctor']);
    $d = Doctor::create([
        'user_id' => $u->id, 'area_id' => $areaId, 'specialty_id' => $specId,
        'phone' => '01000000000', 'experience' => '5', 'consultation_price' => 100, 'status' => 'approved',
    ]);
    $p = Plan::firstOrCreate(['slug' => 'free'], ['name' => 'free', 'price' => 0, 'description' => 'x', 'duration' => 30, 'features' => []]);
    Subscription::create([
        'doctor_id' => $d->id, 'plan_id' => $p->id, 'start_date' => now()->subDay(),
        'end_date' => now()->addMonth(), 'status' => 'active', 'price' => 0,
    ]);

    return $d;
}

function spdSetup(): array
{
    $a1 = DB::table('areas')->insertGetId(['name' => 'Cairo', 'slug' => 'cairo']);
    $a2 = DB::table('areas')->insertGetId(['name' => 'Giza', 'slug' => 'giza']);
    $s1 = DB::table('specialties')->insertGetId(['name' => 'Cardiology', 'title' => 'Cardiology clinic', 'logo' => 'fa-solid fa-tooth', 'slug' => 'cardiology']);
    $s2 = DB::table('specialties')->insertGetId(['name' => 'Dentistry', 'title' => 'Dentistry clinic', 'logo' => 'fa-solid fa-tooth', 'slug' => 'dentistry']);
    spdDoctor('Alpha Smith', $a1, $s1);
    spdDoctor('Beta Jones', $a2, $s2);

    return [$a1, $s1];
}

it('spd control: a plain numeric area keeps only that area', function () {
    [$a1] = spdSetup();
    get('/doctors?area=' . $a1)->assertOk()->assertSee('Alpha Smith')->assertDontSee('Beta Jones');
});

it('spd control: a plain numeric specialty keeps only that specialty', function () {
    [, $s1] = spdSetup();
    get('/doctors?specialty=' . $s1)->assertOk()->assertSee('Alpha Smith')->assertDontSee('Beta Jones');
});

it('spd control: htaccess still routes to index.php', function () {
    expect(file_get_contents(public_path('.htaccess')))->toContain('RewriteRule ^ index.php [L]');
});

it('spd control: the doctor card component has an img tag', function () {
    $src = file_get_contents(resource_path('views/components/home/doctors/card_doctor_clinic_system_component.blade.php'));
    expect(substr_count($src, '<img'))->toBeGreaterThan(0);
});

it('spd odd numeric area values are ignored not interpreted', function (string $suffix) {
    [$a1] = spdSetup();
    get('/doctors?area=' . $a1 . $suffix)->assertOk()->assertSee('Alpha Smith')->assertSee('Beta Jones');
})->with(['.0', 'e0', '.5']);

it('spd odd numeric specialty values are ignored not interpreted', function (string $suffix) {
    [, $s1] = spdSetup();
    get('/doctors?specialty=' . $s1 . $suffix)->assertOk()->assertSee('Alpha Smith')->assertSee('Beta Jones');
})->with(['.0', 'e0', '.5']);

it('spd every img in the doctor card component is lazy', function () {
    $src = file_get_contents(resource_path('views/components/home/doctors/card_doctor_clinic_system_component.blade.php'));
    expect(substr_count($src, 'loading="lazy"'))->toBe(substr_count($src, '<img'));
});

it('spd htaccess caches static assets and never sw.js', function () {
    $h = file_get_contents(public_path('.htaccess'));
    expect($h)->toContain('Cache-Control')->toContain('immutable')->toContain('sw\.js');
});