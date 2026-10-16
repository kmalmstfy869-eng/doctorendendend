<?php

use App\Models\Doctor;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\DB;

use function Pest\Laravel\get;

function spxArea(string $name): int
{
    return DB::table('areas')->insertGetId(['name' => $name, 'slug' => strtolower($name)]);
}

function spxSpecialty(string $name, string $slug): int
{
    return DB::table('specialties')->insertGetId([
        'name' => $name,
        'title' => $name . ' clinic',
        'logo' => 'fa-solid fa-tooth',
        'slug' => $slug,
    ]);
}

function spxDoctor(int $specId, int $areaId, string $name, string $status = 'approved'): Doctor
{
    $u = User::factory()->create(['name' => $name, 'role' => 'doctor']);
    $d = Doctor::create([
        'user_id' => $u->id,
        'area_id' => $areaId,
        'specialty_id' => $specId,
        'phone' => '01000000000',
        'experience' => '5',
        'consultation_price' => 100,
        'status' => $status,
    ]);
    $p = Plan::firstOrCreate(['slug' => 'free'], ['name' => 'free', 'price' => 0, 'description' => 'x', 'duration' => 30, 'features' => []]);
    Subscription::create([
        'doctor_id' => $d->id,
        'plan_id' => $p->id,
        'start_date' => now()->subDay(),
        'end_date' => now()->addMonth(),
        'status' => 'active',
        'price' => 0,
    ]);

    return $d;
}

function spxFind(string $html, string $pattern): ?string
{
    return preg_match($pattern, $html, $m) ? html_entity_decode(trim($m[1])) : null;
}

const SPX_TITLE = '/<title>(.*?)<\/title>/s';
const SPX_DESC = '/<meta name="description" content="([^"]*)"/';
const SPX_CANON = '/<link rel="canonical" href="([^"]*)"/';
const SPX_ROBOTS = '/<meta name="robots" content="([^"]*)"/';

it('spx control: unknown specialty slug is a real 404', function () {
    get('/specialties/no-such-slug')->assertNotFound();
});

it('spx control: a fixture doctor shows on the doctors page', function () {
    $s = spxSpecialty('Cardiology', 'cardiology');
    $a = spxArea('Cairo');
    spxDoctor($s, $a, 'Alpha Smith');

    get('/doctors')->assertOk()->assertSee('Alpha Smith');
});

it('spx lists only approved doctors of that specialty', function () {
    $s = spxSpecialty('Cardiology', 'cardiology');
    $o = spxSpecialty('Dentistry', 'dentistry');
    $a = spxArea('Cairo');
    spxDoctor($s, $a, 'Alpha Smith');
    spxDoctor($o, $a, 'Beta Jones');
    spxDoctor($s, $a, 'Gamma Brown', 'pending');

    get('/specialties/cardiology')->assertOk()
        ->assertSee('Alpha Smith')
        ->assertDontSee('Beta Jones')
        ->assertDontSee('Gamma Brown');
});

it('spx has its own title, h1, description and canonical', function () {
    $s = spxSpecialty('Cardiology', 'cardiology');
    spxDoctor($s, spxArea('Cairo'), 'Alpha Smith');

    $html = get('/specialties/cardiology')->assertOk()->getContent();

    expect(spxFind($html, SPX_TITLE))->toContain('Cardiology')->toContain(config('app.name'));
    preg_match_all('/<h1[^>]*>(.*?)<\/h1>/s', $html, $m);
    expect(strip_tags(implode(' ', $m[1])))->toContain('Cardiology');
    expect(spxFind($html, SPX_DESC))->toContain('Cardiology');
    expect(spxFind($html, SPX_CANON))->toBe(route('specialties.show', 'cardiology'));
});

it('spx two specialties never share a title', function () {
    $a = spxArea('Cairo');
    spxDoctor(spxSpecialty('Cardiology', 'cardiology'), $a, 'Alpha Smith');
    spxDoctor(spxSpecialty('Dentistry', 'dentistry'), $a, 'Beta Jones');

    $t1 = spxFind(get('/specialties/cardiology')->assertOk()->getContent(), SPX_TITLE);
    $t2 = spxFind(get('/specialties/dentistry')->assertOk()->getContent(), SPX_TITLE);

    expect($t1)->not->toBe($t2);
});

it('spx area filter keeps one area and canonical stays on the base page', function () {
    $s = spxSpecialty('Cardiology', 'cardiology');
    $a1 = spxArea('Cairo');
    $a2 = spxArea('Giza');
    spxDoctor($s, $a1, 'Alpha Smith');
    spxDoctor($s, $a2, 'Delta Hill');

    $r = get('/specialties/cardiology?area=' . $a1)->assertOk()
        ->assertSee('Alpha Smith')
        ->assertDontSee('Delta Hill');

    expect(spxFind($r->getContent(), SPX_CANON))->toBe(route('specialties.show', 'cardiology'));
});

it('spx a page number past the last page is a real 404', function () {
    $s = spxSpecialty('Cardiology', 'cardiology');
    spxDoctor($s, spxArea('Cairo'), 'Alpha Smith');

    get('/specialties/cardiology?page=99')->assertNotFound();
});

it('spx odd query input does not break the page', function () {
    $s = spxSpecialty('Cardiology', 'cardiology');
    spxDoctor($s, spxArea('Cairo'), 'Alpha Smith');

    get('/specialties/cardiology?area[]=1&page[]=2')->assertOk();
    get('/specialties/cardiology?area=abc&page=abc')->assertOk();
});

it('spx a specialty with no visible doctors is noindex', function () {
    $s = spxSpecialty('Dermatology', 'dermatology');
    spxDoctor($s, spxArea('Cairo'), 'Gamma Brown', 'pending');

    $html = get('/specialties/dermatology')->assertOk()->getContent();

    expect(spxFind($html, SPX_ROBOTS))->toContain('noindex');
});

it('spx a specialty with doctors is not noindex', function () {
    $s = spxSpecialty('Cardiology', 'cardiology');
    spxDoctor($s, spxArea('Cairo'), 'Alpha Smith');

    $html = get('/specialties/cardiology')->assertOk()->getContent();

    expect((string) spxFind($html, SPX_ROBOTS))->not->toContain('noindex');
});