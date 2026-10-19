<?php

use App\Models\Doctor;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Storage::fake('medical_files'));

function rmActor(string $role): ?User
{
    if ($role === 'guest') {
        return null;
    }
    if ($role === 'user' || $role === 'admin') {
        return User::factory()->create(['role' => $role, 'email_verified_at' => now()]);
    }

    $du = User::factory()->create(['role' => 'doctor', 'email_verified_at' => now()]);
    $n = uniqid();
    $a = DB::table('areas')->insertGetId(['name' => "a$n", 'slug' => "a$n"]);
    $s = DB::table('specialties')->insertGetId(['name' => "s$n", 'title' => "s$n", 'logo' => 'x.png', 'slug' => "s$n"]);
    $d = Doctor::create(['user_id' => $du->id, 'area_id' => $a, 'specialty_id' => $s, 'phone' => '01000000000', 'experience' => '10', 'consultation_price' => 100, 'status' => 'approved']);
    $p = Plan::firstOrCreate(['slug' => 'clinic-system'], ['name' => 'Clinic System', 'price' => 100, 'description' => 'x', 'duration' => 30, 'features' => []]);
    Subscription::create(['doctor_id' => $d->id, 'plan_id' => $p->id, 'start_date' => now()->subDay(), 'end_date' => now()->addMonth(), 'status' => 'active', 'price' => 100]);

    if ($role === 'doctor') {
        return $du;
    }

    $au = User::factory()->create(['role' => 'assistant', 'email_verified_at' => now()]);
    DB::table('doctor_assistants')->insert(['doctor_id' => $d->id, 'user_id' => $au->id, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()]);

    return $au;
}

function rmUris(): array
{
    return collect(Route::getRoutes()->getRoutes())
        ->filter(fn ($r) => in_array('GET', $r->methods(), true) && ! str_contains($r->uri(), '{'))
        ->map(fn ($r) => ltrim($r->uri(), '/'))
        ->reject(fn ($u) => in_array($u, ['up', 'jobs/create'], true))
        ->unique()->sort()->values()->all();
}

function rmSqliteOnly(): array
{
    // 500 على SQLite فقط (الاستعلام صالح على MySQL). تم التأكد من سطر اللوج الفعلي لكل واحد. فحص الصلاحيات لسه شغال عليهم.
    return [
        'doctor clinic/reports' => 'ReportController:77 DAYOFWEEK() غير موجودة في SQLite',
        'admin admin' => 'AdminDashboardController:80 TIMESTAMPDIFF(HOUR,NOW(),..) غير موجودة في SQLite',
        'admin admin/dashboard' => 'نفس سبب admin',
        'admin admin/finance' => 'FinanceController:41 DATE_FORMAT() غير موجودة في SQLite',
    ];
}

function rmCheck(string $role, string $uri, int $s): ?string
{
    if ($s >= 500) {
        return array_key_exists($role.' '.$uri, rmSqliteOnly()) ? null : "server error $s";
    }
    if (in_array($uri, ['robots.txt', 'sitemap.xml'], true)) {
        return $s === 200 ? null : "expected 200 got $s";
    }

    $area = ($uri === 'admin' || str_starts_with($uri, 'admin/')) ? 'admin'
        : (str_starts_with($uri, 'clinic/') ? 'clinic'
        : (str_starts_with($uri, 'doctor/') ? 'doctor' : 'public'));

    $ok = match ($area) {
        'admin' => $role === 'admin' ? [200, 302] : ($role === 'guest' ? [302] : [403]),
        'doctor' => $role === 'doctor' ? [200, 302] : ($role === 'guest' ? [302] : [403]),
        'clinic' => in_array($role, ['doctor', 'assistant'], true) ? [200, 302, 403] : [302],
        default => in_array($role, ['assistant', 'admin'], true) ? [302] : [200, 302],
    };

    return in_array($s, $ok, true) ? null : 'expected '.implode('/', $ok)." got $s";
}

it('route role matrix has no 5xx and no access leaks', function (string $role) {
    $actor = rmActor($role);
    $bad = [];

    foreach (rmUris() as $uri) {
        $path = '/'.$uri;
        $r = $actor ? $this->actingAs($actor)->get($path) : $this->get($path);
        $e = rmCheck($role, $uri, $r->status());
        if ($e !== null) {
            $bad[] = "$role GET $path => $e";
        }
    }

    expect($bad)->toBe([]);
})->with(['guest', 'user', 'doctor', 'assistant', 'admin']);
