<?php

use App\Models\Doctor;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\DB;

use function Pest\Laravel\get;

function nixDoctor(string $status): Doctor
{
    $area = DB::table('areas')->insertGetId(['name' => 'Cairo' . uniqid(), 'slug' => 'cairo' . uniqid()]);
    $spec = DB::table('specialties')->insertGetId(['name' => 'Spec' . uniqid(), 'title' => 'Spec clinic', 'logo' => 'fa-solid fa-tooth', 'slug' => 'spec' . uniqid()]);
    $u = User::factory()->create(['role' => 'doctor']);
    $d = Doctor::create([
        'user_id' => $u->id, 'area_id' => $area, 'specialty_id' => $spec,
        'phone' => '01000000000', 'experience' => '5', 'consultation_price' => 100, 'status' => $status,
    ]);
    $p = Plan::firstOrCreate(['slug' => 'free'], ['name' => 'free', 'price' => 0, 'description' => 'x', 'duration' => 30, 'features' => []]);
    Subscription::create([
        'doctor_id' => $d->id, 'plan_id' => $p->id, 'start_date' => now()->subDay(),
        'end_date' => now()->addMonth(), 'status' => 'active', 'price' => 0,
    ]);

    return $d;
}

it('nix control: home and doctors list carry no noindex header', function () {
    foreach (['/', '/doctors', '/specialties', '/faq'] as $p) {
        expect((string) get($p)->assertOk()->headers->get('X-Robots-Tag'))->not->toContain('noindex');
    }
});

it('nix control: an approved doctor page is 200 and indexable', function () {
    $d = nixDoctor('approved');
    $r = get('/doctors/' . $d->id)->assertOk();
    expect((string) $r->headers->get('X-Robots-Tag'))->not->toContain('noindex');
});

it('nix private paths send X-Robots-Tag noindex', function (string $path) {
    expect((string) get($path)->headers->get('X-Robots-Tag'))->toContain('noindex');
})->with(['/login', '/register', '/forgot-password', '/confirm-password', '/verify-email', '/profile', '/jobs/create', '/admin']);

it('nix a pending doctor is a real 404 not a redirect', function () {
    get('/doctors/' . nixDoctor('pending')->id)->assertNotFound();
});

it('nix a rejected doctor is a real 404 not a redirect', function () {
    get('/doctors/' . nixDoctor('rejected')->id)->assertNotFound();
});