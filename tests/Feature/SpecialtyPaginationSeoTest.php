<?php

use App\Models\Doctor;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\DB;

use function Pest\Laravel\get;

function sppSetup(int $n): array
{
    $specId = DB::table('specialties')->insertGetId([
        'name' => 'Cardiology',
        'title' => 'Cardiology clinic',
        'logo' => 'fa-solid fa-tooth',
        'slug' => 'cardiology',
    ]);
    $areaId = DB::table('areas')->insertGetId(['name' => 'Cairo', 'slug' => 'cairo']);
    $plan = Plan::firstOrCreate(['slug' => 'free'], ['name' => 'free', 'price' => 0, 'description' => 'x', 'duration' => 30, 'features' => []]);

    for ($i = 1; $i <= $n; $i++) {
        $u = User::factory()->create(['name' => 'Doc Number ' . $i, 'role' => 'doctor']);
        $d = Doctor::create([
            'user_id' => $u->id,
            'area_id' => $areaId,
            'specialty_id' => $specId,
            'phone' => '01000000000',
            'experience' => '5',
            'consultation_price' => 100,
            'status' => 'approved',
        ]);
        Subscription::create([
            'doctor_id' => $d->id,
            'plan_id' => $plan->id,
            'start_date' => now()->subDay(),
            'end_date' => now()->addMonth(),
            'status' => 'active',
            'price' => 0,
        ]);
    }

    return [$specId, $areaId];
}

function sppFind(string $html, string $pattern): ?string
{
    return preg_match($pattern, $html, $m) ? html_entity_decode(trim($m[1])) : null;
}

const SPP_CANON = '/<link rel="canonical" href="([^"]*)"/';
const SPP_ROBOTS = '/<meta name="robots" content="([^"]*)"/';

it('spp control: page one canonical is the base url and indexable', function () {
    sppSetup(13);
    $html = get('/specialties/cardiology')->assertOk()->getContent();

    expect(sppFind($html, SPP_CANON))->toBe(route('specialties.show', 'cardiology'));
    expect((string) sppFind($html, SPP_ROBOTS))->not->toContain('noindex');
});

it('spp control: a filtered page is noindex with the base canonical', function () {
    [, $areaId] = sppSetup(13);
    $html = get('/specialties/cardiology?area=' . $areaId . '&page=1')->assertOk()->getContent();

    expect(sppFind($html, SPP_CANON))->toBe(route('specialties.show', 'cardiology'));
    expect(sppFind($html, SPP_ROBOTS))->toContain('noindex');
});

it('spp control: page two keeps the form action and data-url on the base url', function () {
    sppSetup(13);
    $html = get('/specialties/cardiology?page=2')->assertOk()->getContent();
    $base = route('specialties.show', 'cardiology');

    expect($html)->toContain('action="' . $base . '"');
    expect($html)->toContain('data-url="' . $base . '"');
});

it('spp page two has its own canonical and is indexable', function () {
    sppSetup(13);
    $html = get('/specialties/cardiology?page=2')->assertOk()->getContent();

    expect(sppFind($html, SPP_CANON))->toBe(route('specialties.show', 'cardiology') . '?page=2');
    expect((string) sppFind($html, SPP_ROBOTS))->not->toContain('noindex');
});

it('spp a filtered page two points back to the base page and is noindex', function () {
    [, $areaId] = sppSetup(13);
    $html = get('/specialties/cardiology?area=' . $areaId . '&page=2')->assertOk()->getContent();

    expect(sppFind($html, SPP_CANON))->toBe(route('specialties.show', 'cardiology'));
    expect(sppFind($html, SPP_ROBOTS))->toContain('noindex');
});