<?php

use App\Models\Doctor;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Storage::fake('medical_files'));

function rxDoctor(string $k): array
{
    $u = User::factory()->create(['role' => 'doctor', 'email_verified_at' => now()]);
    $a = DB::table('areas')->insertGetId(['name' => "a$k", 'slug' => "a$k"]);
    $s = DB::table('specialties')->insertGetId(['name' => "s$k", 'title' => "s$k", 'logo' => 'x.png', 'slug' => "s$k"]);
    $d = Doctor::create(['user_id' => $u->id, 'area_id' => $a, 'specialty_id' => $s, 'phone' => '01000000000', 'experience' => '10', 'consultation_price' => 100, 'status' => 'approved']);
    $p = Plan::firstOrCreate(['slug' => 'clinic-system'], ['name' => 'Clinic System', 'price' => 100, 'description' => 'x', 'duration' => 30, 'features' => []]);
    Subscription::create(['doctor_id' => $d->id, 'plan_id' => $p->id, 'start_date' => now()->subDay(), 'end_date' => now()->addMonth(), 'status' => 'active', 'price' => 100]);

    return [$u, $d];
}

function rxSnap(array $tables): string
{
    return md5(collect($tables)->map(fn ($t) => DB::table($t)->get()->toJson())->implode('|'));
}

function rxActor(string $role): ?User
{
    if ($role === 'guest') {
        return null;
    }
    if ($role === 'user' || $role === 'admin') {
        return User::factory()->create(['role' => $role, 'email_verified_at' => now()]);
    }
    [$u, $d] = rxDoctor('R'.uniqid());
    if ($role === 'doctor') {
        return $u;
    }
    $au = User::factory()->create(['role' => 'assistant', 'email_verified_at' => now()]);
    DB::table('doctor_assistants')->insert(['doctor_id' => $d->id, 'user_id' => $au->id, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()]);

    return $au;
}

it('doctor B cannot touch doctor A assistants or notifications', function () {
    [$ua, $da] = rxDoctor('A');
    [$ub] = rxDoctor('B');
    $au = User::factory()->create(['role' => 'assistant', 'email_verified_at' => now()]);
    $aid = DB::table('doctor_assistants')->insertGetId(['doctor_id' => $da->id, 'user_id' => $au->id, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()]);
    $nid = DB::table('doctor_notifications')->insertGetId(['doctor_id' => $da->id, 'type' => 'test', 'title' => 't', 'message' => 'm', 'is_read' => 0, 'created_at' => now(), 'updated_at' => now()]);
    $tables = ['doctor_assistants', 'doctor_notifications', 'users'];
    $before = rxSnap($tables);
    $bad = [];
    $cases = [['PUT', "/clinic/assistants/$aid", ['name' => 'Hacked', 'email' => 'hacked@example.com']], ['PATCH', "/clinic/assistants/$aid/toggle-status", []], ['DELETE', "/clinic/assistants/$aid", []], ['DELETE', "/doctor/notifications/$nid", []], ['GET', "/doctor/notifications/$nid/read", []]];
    foreach ($cases as [$m, $path, $data]) {
        Cache::flush();
        $s = $this->actingAs($ub)->call($m, $path, $data)->status();
        if (! in_array($s, [302, 403, 404], true)) {
            $bad[] = "B $m $path => $s";
        }
    }
    if (rxSnap($tables) !== $before) {
        $bad[] = 'B changed data';
    }
    Cache::flush();
    $this->actingAs($ua)->patch("/clinic/assistants/$aid/toggle-status");
    if (rxSnap($tables) === $before) {
        $bad[] = 'positive control: owner toggle changed nothing';
    }
    expect($bad)->toBe([]);
});

it('every parameterized non-GET-safe route with a missing id never 500s', function (string $role) {
    $actor = rxActor($role);
    $bad = [];
    $n = 0;
    foreach (Route::getRoutes()->getRoutes() as $r) {
        if (! str_contains($r->uri(), '{')) {
            continue;
        }
        $m = collect($r->methods())->first(fn ($x) => $x !== 'HEAD');
        $path = '/'.preg_replace('/\{[^}]+\}/', '999999', ltrim($r->uri(), '/'));
        $n++;
        Cache::flush();
        $res = $actor ? $this->actingAs($actor)->call($m, $path) : $this->call($m, $path);
        if ($res->status() >= 500) {
            $bad[] = "$role $m $path => ".$res->status();
        }
    }
    expect($n)->toBeGreaterThan(50)->and($bad)->toBe([]);
})->with(['guest', 'user', 'doctor', 'assistant', 'admin']);
