<?php

use App\Models\Doctor;
use App\Models\Job;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\DB;

use function Pest\Laravel\get;

const SEO_ENUMS = ['job_type' => 'دوام كامل', 'experience' => 'أقل من سنة', 'status' => 'pending'];
const SEO_DESC = '/<meta name="description" content="([^"]*)"/';
const SEO_CANON = '/<link rel="canonical" href="([^"]*)"/';
const SEO_ROBOTS = '/<meta name="robots" content="([^"]*)"/';
const SEO_TITLE = '/<title>(.*?)<\/title>/s';

function seoBase(): string
{
    return rtrim((string) config('app.url'), '/');
}

function seoTag(string $html, string $pattern): ?string
{
    return preg_match($pattern, $html, $m) ? html_entity_decode(trim($m[1]), ENT_QUOTES, 'UTF-8') : null;
}

function seoCount(string $html, string $pattern): int
{
    return (int) preg_match_all($pattern, $html);
}

function seoDoctor(): Doctor
{
    $area = DB::table('areas')->insertGetId(['name' => 'Cairo', 'slug' => 'cairo']);
    $spec = DB::table('specialties')->insertGetId(['name' => 'Cardiology', 'title' => 'Cardiology clinic', 'logo' => 'fa-solid fa-tooth', 'slug' => 'cardiology']);
    $u = User::factory()->create(['name' => 'Alpha Smith', 'role' => 'doctor']);
    $d = Doctor::create([
        'user_id' => $u->id, 'area_id' => $area, 'specialty_id' => $spec,
        'phone' => '01000000000', 'experience' => '5', 'consultation_price' => 100, 'status' => 'approved',
    ]);
    $p = Plan::firstOrCreate(['slug' => 'free'], ['name' => 'free', 'price' => 0, 'description' => 'x', 'duration' => 30, 'features' => []]);
    Subscription::create([
        'doctor_id' => $d->id, 'plan_id' => $p->id, 'start_date' => now()->subDay(),
        'end_date' => now()->addMonth(), 'status' => 'active', 'price' => 0,
    ]);

    return $d;
}

function seoJob(string $title, string $company = 'Acme Hospital'): Job
{
    $data = array_merge([
        'user_id' => User::factory()->create()->id,
        'title' => $title,
        'company_name' => $company,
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
    ], SEO_ENUMS);

    return Job::create(array_merge($data, ['status' => 'approved', 'application_deadline' => now()->addDays(5)]));
}

it('seo control: home answers 200 with lang ar and rtl', function () {
    get('/')->assertOk()->assertSee('lang="ar" dir="rtl"', false);
});

it('seo control: lang keys exist', function () {
    foreach (['home_desc', 'about_title', 'about_desc', 'faq_desc', 'contact_desc', 'doctors_desc', 'specialties_desc', 'jobs_desc', 'doctor_title', 'doctor_desc', 'job_title', 'job_desc'] as $k) {
        expect(trans('seo.' . $k, [], 'ar'))->not->toBe('seo.' . $k);
    }
});

it('seo control: specialty page has exactly one description, canonical and robots tag', function () {
    $s = DB::table('specialties')->insertGetId(['name' => 'Dental', 'title' => 'Dental clinic', 'logo' => 'fa-solid fa-tooth', 'slug' => 'dental']);
    $html = get('/specialties/dental')->assertOk()->getContent();
    expect(seoCount($html, SEO_DESC))->toBe(1);
    expect(seoCount($html, SEO_CANON))->toBe(1);
    expect(seoCount($html, SEO_ROBOTS))->toBe(1);
});

it('seo control: unfiltered doctors list is not noindex', function () {
    expect((string) seoTag(get('/doctors')->assertOk()->getContent(), SEO_ROBOTS))->not->toContain('noindex');
});

it('seo home has description, canonical and social tags', function () {
    $html = get('/')->assertOk()->getContent();
    expect(seoCount($html, SEO_DESC))->toBe(1);
    expect(seoTag($html, SEO_DESC))->not->toBeEmpty();
    expect(seoTag($html, SEO_CANON))->toBe(seoBase() . '/');
    foreach (['og:title', 'og:description', 'og:url', 'og:type', 'og:image', 'og:site_name'] as $p) {
        expect($html)->toContain('property="' . $p . '"');
    }
    foreach (['twitter:card', 'twitter:title', 'twitter:description'] as $n) {
        expect($html)->toContain('name="' . $n . '"');
    }
});

it('seo public pages each have a unique title, one description and one canonical', function () {
    $titles = [];
    foreach (['/', '/about-me', '/faq', '/contact', '/doctors', '/specialties', '/jobs'] as $p) {
        $html = get($p)->assertOk()->getContent();
        expect(seoCount($html, SEO_DESC))->toBe(1);
        expect(seoCount($html, SEO_CANON))->toBe(1);
        expect(seoTag($html, SEO_CANON))->toBe(seoBase() . ($p === '/' ? '/' : $p));
        $titles[] = seoTag($html, SEO_TITLE);
    }
    expect(array_unique($titles))->toHaveCount(count($titles));
});

it('seo doctor page title and description carry name, specialty and area', function () {
    $d = seoDoctor();
    $html = get('/doctors/' . $d->id)->assertOk()->getContent();
    $title = seoTag($html, SEO_TITLE);
    foreach (['Alpha Smith', 'Cardiology', 'Cairo', config('app.name')] as $w) {
        expect($title)->toContain($w);
    }
    expect(seoCount($html, SEO_DESC))->toBe(1);
    expect(seoTag($html, SEO_DESC))->toContain('Alpha Smith');
    expect(seoTag($html, SEO_CANON))->toBe(seoBase() . '/doctors/' . $d->id);
});

it('seo job page title carries job title and company', function () {
    $j = seoJob('Head Nurse');
    $html = get('/jobs/' . $j->id)->assertOk()->getContent();
    $title = seoTag($html, SEO_TITLE);
    expect($title)->toContain('Head Nurse')->toContain('Acme Hospital');
    expect(seoCount($html, SEO_DESC))->toBe(1);
    expect(seoTag($html, SEO_DESC))->toContain('Head Nurse');
});

it('seo user data in the head is escaped', function () {
    $j = seoJob('Nurse "A" <script>alert(1)</script>');
    $r = get('/jobs/' . $j->id)->assertOk();
    $r->assertDontSee('<script>alert(1)</script>', false);
    expect(seoTag($r->getContent(), SEO_DESC))->toContain('Nurse "A"');
});

it('seo filtered doctors lists are noindex with the base canonical', function (string $qs) {
    $html = get('/doctors?' . $qs)->assertOk()->getContent();
    expect(seoTag($html, SEO_ROBOTS))->toContain('noindex');
    expect(seoTag($html, SEO_CANON))->toBe(seoBase() . '/doctors');
})->with(['q=abc', 'area=1', 'specialty=1', 'sort=price']);

it('seo filtered jobs list is noindex', function () {
    $html = get('/jobs?q=abc')->assertOk()->getContent();
    expect(seoTag($html, SEO_ROBOTS))->toContain('noindex');
    expect(seoTag($html, SEO_CANON))->toBe(seoBase() . '/jobs');
});