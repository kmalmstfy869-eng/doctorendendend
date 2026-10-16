<?php

use App\Models\Doctor;
use App\Models\Job;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\DB;

use function Pest\Laravel\get;

function smpDoctor(int $specId, int $areaId, string $name, string $status = 'approved'): Doctor
{
    $u = User::factory()->create(['name' => $name, 'role' => 'doctor']);
    $d = Doctor::create([
        'user_id' => $u->id, 'area_id' => $areaId, 'specialty_id' => $specId,
        'phone' => '01000000000', 'experience' => '5', 'consultation_price' => 100, 'status' => $status,
    ]);
    $p = Plan::firstOrCreate(['slug' => 'free'], ['name' => 'free', 'price' => 0, 'description' => 'x', 'duration' => 30, 'features' => []]);
    Subscription::create([
        'doctor_id' => $d->id, 'plan_id' => $p->id, 'start_date' => now()->subDay(),
        'end_date' => now()->addMonth(), 'status' => 'active', 'price' => 0,
    ]);

    return $d;
}

const SMP_ENUMS = ['job_type' => 'دوام كامل', 'experience' => 'أقل من سنة', 'status' => 'pending'];

function smpJob(string $status, $deadline): Job
{
    $data = array_merge([
        'user_id' => User::factory()->create()->id,
        'title' => 'Job ' . uniqid(),
        'company_name' => 'Company',
        'phone' => '01000000000',
        'whatsapp' => '01000000000',
        'category' => 'general',
        'qualification' => 'general',
        'location' => 'Cairo',
        'job_type' => 'full-time',
        'experience' => '1',
        'salary_min' => 1000,
        'salary_max' => 2000,
        'description' => 'Description text',
        'vacancies' => 1,
        'working_hours' => '8',
        'working_days' => '5',
    ], SMP_ENUMS);

    return Job::create(array_merge($data, [
        'status' => $status,
        'application_deadline' => $deadline,
    ]));
}

function smpBase(): string
{
    return rtrim((string) config('app.url'), '/');
}

function smpXml(string $body): SimpleXMLElement
{
    $x = simplexml_load_string($body);
    expect($x)->not->toBeFalse();
    $x->registerXPathNamespace('s', 'http://www.sitemaps.org/schemas/sitemap/0.9');

    return $x;
}

function smpLocs(string $body): array
{
    return array_map('strval', smpXml($body)->xpath('//s:url/s:loc'));
}

function smpSetup(): array
{
    $area = DB::table('areas')->insertGetId(['name' => 'Cairo', 'slug' => 'cairo']);
    $spec = DB::table('specialties')->insertGetId(['name' => 'Cardiology', 'title' => 'Cardiology clinic', 'logo' => 'fa-solid fa-tooth', 'slug' => 'cardiology']);
    DB::table('specialties')->insertGetId(['name' => 'Empty', 'title' => 'Empty clinic', 'logo' => 'fa-solid fa-tooth', 'slug' => 'empty-spec']);
    $ok = smpDoctor($spec, $area, 'Alpha Smith');
    $pending = smpDoctor($spec, $area, 'Gamma Brown', 'pending');

    return [$ok, $pending];
}

it('smp control: home answers 200', function () {
    get('/')->assertOk();
});

it('smp control: robots.txt points at the sitemap url', function () {
    expect(get('/robots.txt')->assertOk()->getContent())->toContain(smpBase() . '/sitemap.xml');
});

it('smp sitemap is valid xml with the right content type', function () {
    smpSetup();
    $r = get('/sitemap.xml')->assertOk();
    expect($r->headers->get('Content-Type'))->toContain('xml');
    expect(smpLocs($r->getContent()))->not->toBeEmpty();
});

it('smp sitemap has the public static pages and never the private ones', function () {
    smpSetup();
    $locs = smpLocs(get('/sitemap.xml')->assertOk()->getContent());
    foreach (['/', '/about-me', '/faq', '/contact', '/doctors', '/specialties', '/jobs'] as $p) {
        expect($locs)->toContain(smpBase() . $p);
    }
    foreach (['/login', '/register', '/profile', '/admin', '/jobs/create'] as $p) {
        expect($locs)->not->toContain(smpBase() . $p);
    }
});

it('smp sitemap lists approved doctors only, with lastmod', function () {
    [$ok, $pending] = smpSetup();
    $body = get('/sitemap.xml')->assertOk()->getContent();
    $locs = smpLocs($body);
    $loc = smpBase() . '/doctors/' . $ok->id;

    expect($locs)->toContain($loc);
    expect($locs)->not->toContain(smpBase() . '/doctors/' . $pending->id);
    expect(smpXml($body)->xpath("//s:url[s:loc='" . $loc . "']/s:lastmod"))->toHaveCount(1);
});

it('smp sitemap lists only specialties that have a visible doctor', function () {
    smpSetup();
    $locs = smpLocs(get('/sitemap.xml')->assertOk()->getContent());

    expect($locs)->toContain(smpBase() . '/specialties/cardiology');
    expect($locs)->not->toContain(smpBase() . '/specialties/empty-spec');
});

it('smp sitemap lists only active jobs', function () {
    smpSetup();
    $good = smpJob('approved', now()->addDays(5));
    $pending = smpJob('pending', now()->addDays(5));
    $expired = smpJob('approved', now()->subDay());
    $locs = smpLocs(get('/sitemap.xml')->assertOk()->getContent());

    expect($locs)->toContain(smpBase() . '/jobs/' . $good->id);
    expect($locs)->not->toContain(smpBase() . '/jobs/' . $pending->id);
    expect($locs)->not->toContain(smpBase() . '/jobs/' . $expired->id);
});