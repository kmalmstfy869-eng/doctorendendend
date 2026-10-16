<?php

use App\Models\Doctor;
use App\Models\Job;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\DB;

use function Pest\Laravel\get;

const JLD_ENUMS = ['job_type' => 'دوام كامل', 'experience' => 'أقل من سنة', 'status' => 'pending'];

function jldBase(): string
{
    return rtrim((string) config('app.url'), '/');
}

function jldBlocks(string $html): array
{
    preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $m);

    return array_map(fn ($j) => json_decode($j, true, 512, JSON_THROW_ON_ERROR), $m[1]);
}

function jldFind(array $blocks, string $type): ?array
{
    foreach ($blocks as $b) {
        if (($b['@type'] ?? null) === $type) {
            return $b;
        }
    }

    return null;
}

function jldDoctor(string $name = 'Alpha Smith', ?string $address = null): Doctor
{
    $area = DB::table('areas')->insertGetId(['name' => 'Cairo', 'slug' => 'cairo']);
    $spec = DB::table('specialties')->insertGetId(['name' => 'Cardiology', 'title' => 'Cardiology clinic', 'logo' => 'fa-solid fa-tooth', 'slug' => 'cardiology']);
    $u = User::factory()->create(['name' => $name, 'role' => 'doctor']);
    $d = Doctor::create([
        'user_id' => $u->id, 'area_id' => $area, 'specialty_id' => $spec,
        'phone' => '01000000000', 'experience' => '5', 'consultation_price' => 100, 'status' => 'approved',
        'address' => $address,
    ]);
    $p = Plan::firstOrCreate(['slug' => 'free'], ['name' => 'free', 'price' => 0, 'description' => 'x', 'duration' => 30, 'features' => []]);
    Subscription::create([
        'doctor_id' => $d->id, 'plan_id' => $p->id, 'start_date' => now()->subDay(),
        'end_date' => now()->addMonth(), 'status' => 'active', 'price' => 0,
    ]);

    return $d;
}

function jldJob(string $title): Job
{
    $data = array_merge([
        'user_id' => User::factory()->create()->id,
        'title' => $title,
        'company_name' => 'Acme Hospital',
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
    ], JLD_ENUMS);

    return Job::create(array_merge($data, ['status' => 'approved', 'application_deadline' => now()->addDays(5)]));
}

it('jld control: home and an approved doctor page answer 200', function () {
    get('/')->assertOk();
    get('/doctors/' . jldDoctor()->id)->assertOk();
});

it('jld control: the doctors list answers 200', function () {
    get('/doctors')->assertOk();
});

it('jld home has WebSite and Organization', function () {
    $blocks = jldBlocks(get('/')->assertOk()->getContent());
    $site = jldFind($blocks, 'WebSite');
    $org = jldFind($blocks, 'Organization');

    expect($site['name'])->toBe(config('app.name'));
    expect($site['url'])->toBe(jldBase() . '/');
    expect($org['name'])->toBe(config('app.name'));
    expect($org['url'])->toBe(jldBase() . '/');
});

it('jld doctor page has a Physician and a 3 level breadcrumb', function () {
    $d = jldDoctor('Alpha Smith', 'Street 1');
    $blocks = jldBlocks(get('/doctors/' . $d->id)->assertOk()->getContent());
    $doc = jldFind($blocks, 'Physician');
    $bc = jldFind($blocks, 'BreadcrumbList');

    expect($doc['name'])->toBe('Alpha Smith');
    expect($doc['url'])->toBe(jldBase() . '/doctors/' . $d->id);
    expect($doc['knowsAbout'])->toBe('Cardiology');
    expect($doc['address']['addressLocality'])->toBe('Cairo');
    expect($doc['address']['streetAddress'])->toBe('Street 1');
    expect($doc)->not->toHaveKey('telephone');
    expect($bc['itemListElement'])->toHaveCount(3);
    expect($bc['itemListElement'][0]['item'])->toBe(jldBase() . '/');
    expect($bc['itemListElement'][2]['name'])->toBe('Alpha Smith');
    expect($bc['itemListElement'][2]['position'])->toBe(3);
});

it('jld doctor without an address has no street address', function () {
    $d = jldDoctor('Alpha Smith', null);
    $doc = jldFind(jldBlocks(get('/doctors/' . $d->id)->assertOk()->getContent()), 'Physician');

    expect($doc['address'])->not->toHaveKey('streetAddress');
});

it('jld hostile user data cannot break out of the script tag', function () {
    $evil = 'X</script><script>alert(1)</script>';
    $d = jldDoctor($evil);
    $r = get('/doctors/' . $d->id)->assertOk();

    $r->assertDontSee('</script><script>alert(1)</script>', false);
    expect(jldFind(jldBlocks($r->getContent()), 'Physician')['name'])->toBe($evil);
});

it('jld public pages have a two level breadcrumb', function (string $path, string $key) {
    $bc = jldFind(jldBlocks(get($path)->assertOk()->getContent()), 'BreadcrumbList');

    expect($bc['itemListElement'])->toHaveCount(2);
    expect($bc['itemListElement'][1]['item'])->toBe(jldBase() . $path);
})->with([['/doctors', 'd'], ['/specialties', 's'], ['/jobs', 'j'], ['/about-me', 'a'], ['/faq', 'f'], ['/contact', 'c']]);

it('jld specialty page has a 3 level breadcrumb', function () {
    DB::table('specialties')->insertGetId(['name' => 'Dental', 'title' => 'Dental clinic', 'logo' => 'fa-solid fa-tooth', 'slug' => 'dental']);
    $bc = jldFind(jldBlocks(get('/specialties/dental')->assertOk()->getContent()), 'BreadcrumbList');

    expect($bc['itemListElement'])->toHaveCount(3);
    expect($bc['itemListElement'][2]['name'])->toBe('Dental');
    expect($bc['itemListElement'][2]['item'])->toBe(jldBase() . '/specialties/dental');
});

it('jld job page has a 3 level breadcrumb and hostile titles stay inert', function () {
    $j = jldJob('Nurse </script><script>alert(2)</script>');
    $r = get('/jobs/' . $j->id)->assertOk();
    $bc = jldFind(jldBlocks($r->getContent()), 'BreadcrumbList');

    $r->assertDontSee('</script><script>alert(2)</script>', false);
    expect($bc['itemListElement'])->toHaveCount(3);
    expect($bc['itemListElement'][2]['name'])->toBe('Nurse </script><script>alert(2)</script>');
});