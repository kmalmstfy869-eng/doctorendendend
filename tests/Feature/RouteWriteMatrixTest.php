<?php

use App\Models\BlockedSlot;
use App\Models\ClinicSchedule;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\PatientNote;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Prescription;
use App\Models\Subscription;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Storage::fake('medical_files'));

function rwDoctor(string $k): array
{
    $u = User::factory()->create(['role' => 'doctor', 'email_verified_at' => now()]);
    $a = DB::table('areas')->insertGetId(['name' => "a$k", 'slug' => "a$k"]);
    $s = DB::table('specialties')->insertGetId(['name' => "s$k", 'title' => "s$k", 'logo' => 'x.png', 'slug' => "s$k"]);
    $d = Doctor::create(['user_id' => $u->id, 'area_id' => $a, 'specialty_id' => $s, 'phone' => '01000000000', 'experience' => '10', 'consultation_price' => 100, 'status' => 'approved']);
    $p = Plan::firstOrCreate(['slug' => 'clinic-system'], ['name' => 'Clinic System', 'price' => 100, 'description' => 'x', 'duration' => 30, 'features' => []]);
    Subscription::create(['doctor_id' => $d->id, 'plan_id' => $p->id, 'start_date' => now()->subDay(), 'end_date' => now()->addMonth(), 'status' => 'active', 'price' => 100]);

    return [$u, $d];
}

function rwVictim(Doctor $d): array
{
    $x = ['doctor_id' => $d->id];
    $day = now()->toDateString();
    $p = Patient::create($x + ['name' => 'Victim', 'phone' => '01011111111']);
    $y = $x + ['patient_id' => $p->id];

    return [
        'patient' => $p,
        'visit' => Visit::create($y + ['visit_date' => $day]),
        'rx' => Prescription::create($y + ['prescription_date' => $day, 'medications' => [['name' => 'x']]]),
        'pay' => Payment::create($y + ['type' => 'income', 'title' => 't', 'amount' => 10, 'paid_at' => $day]),
        'note' => PatientNote::create($y + ['note' => 'n']),
        'sch' => ClinicSchedule::create($x + ['day_of_week' => 1, 'start_time' => '09:00', 'end_time' => '17:00', 'slot_duration' => 30, 'is_active' => true]),
        'slot' => BlockedSlot::create($x + ['date' => now()->addDay()->toDateString(), 'start_time' => '10:00']),
    ];
}

function rwSnap(): array
{
    $o = [];
    foreach (['users', 'doctors', 'patients', 'visits', 'prescriptions', 'payments', 'bookings', 'patient_notes', 'patient_files', 'finance_entries', 'subscriptions', 'jobs', 'ratings', 'areas', 'specialties', 'doctor_assistants', 'clinic_schedules', 'blocked_slots', 'plans'] as $t) {
        if (Schema::hasTable($t)) {
            $o[$t] = md5(DB::table($t)->get()->toJson());
        }
    }

    return $o;
}

function rwArea(string $raw): string
{
    return str_starts_with($raw, 'admin/') ? 'admin' : (str_starts_with($raw, 'clinic/') ? 'clinic' : 'doctor');
}

function rwSub(string $uri, array $ids): ?string
{
    $ok = true;
    $u = preg_replace_callback('/\{(\w+)\??\}/', function ($m) use ($ids, &$ok) {
        if (! isset($ids[$m[1]])) {
            $ok = false;

            return '';
        }

        return $ids[$m[1]];
    }, $uri);

    return $ok ? '/'.$u : null;
}

function rwMethod($r): string
{
    return collect($r->methods())->first(fn ($x) => $x !== 'HEAD');
}

it('unauthorized roles cannot write to admin, clinic or doctor routes', function (string $role) {
    [$ua, $da] = rwDoctor('A');
    rwVictim($da);
    $allowed = ['guest' => [], 'user' => [], 'admin' => ['admin'], 'doctor' => ['doctor', 'clinic'], 'assistant' => ['clinic']];
    $actor = match ($role) {
        'guest' => null,
        'doctor' => $ua,
        'assistant' => User::factory()->create(['role' => 'assistant', 'email_verified_at' => now()]),
        default => User::factory()->create(['role' => $role, 'email_verified_at' => now()]),
    };
    if ($role === 'assistant') {
        DB::table('doctor_assistants')->insert(['doctor_id' => $da->id, 'user_id' => $actor->id, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()]);
    }
    $before = rwSnap();
    $bad = [];
    foreach (Route::getRoutes()->getRoutes() as $r) {
        $raw = ltrim($r->uri(), '/');
        $m = rwMethod($r);
        if ($m === 'GET' || ! preg_match('#^(admin|clinic|doctor)/#', $raw) || in_array(rwArea($raw), $allowed[$role], true)) {
            continue;
        }
        $path = '/'.preg_replace('/\{[^}]+\}/', '1', $raw);
        Cache::flush();
        $res = $actor ? $this->actingAs($actor)->call($m, $path) : $this->call($m, $path);
        if (! in_array($res->status(), [302, 403, 404], true)) {
            $bad[] = "$role $m $path => ".$res->status();
        }
    }
    if (rwSnap() !== $before) {
        $bad[] = "$role changed data";
    }
    expect($bad)->toBe([]);
})->with(['guest', 'user', 'doctor', 'assistant', 'admin']);

it('doctor B cannot read or write doctor A rows by id', function () {
    [$ua, $da] = rwDoctor('A');
    [$ub] = rwDoctor('B');
    $v = rwVictim($da);
    $ids = ['patient' => $v['patient']->id, 'visit' => $v['visit']->id, 'prescription' => $v['rx']->id, 'payment' => $v['pay']->id, 'schedule' => $v['sch']->id, 'blockedSlot' => $v['slot']->id, 'patientNote' => $v['note']->id];
    $before = rwSnap();
    $bad = [];
    $n = 0;
    foreach (Route::getRoutes()->getRoutes() as $r) {
        $raw = ltrim($r->uri(), '/');
        $path = (str_starts_with($raw, 'clinic/') && str_contains($raw, '{')) ? rwSub($raw, $ids) : null;
        if ($path === null) {
            continue;
        }
        $m = rwMethod($r);
        $n++;
        Cache::flush();
        $rb = $this->actingAs($ub)->call($m, $path);
        if (! in_array($rb->status(), [302, 403, 404], true) || str_contains((string) $rb->getContent(), 'Victim')) {
            $bad[] = "B $m $path => ".$rb->status();
        }
        if ($m === 'GET') {
            Cache::flush();
            $ra = $this->actingAs($ua)->get($path);
            if ($ra->status() >= 500) {
                $bad[] = "A GET $path => ".$ra->status();
            }
        }
    }
    if (rwSnap() !== $before) {
        $bad[] = 'data changed';
    }
    expect($n)->toBeGreaterThan(0)->and($bad)->toBe([]);
});

it('authorized empty writes never 500 and change nothing', function () {
    [$ua, $da] = rwDoctor('A');
    rwVictim($da);
    $admin = User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);
    $cases = [[$ua, 'clinic.patients.store'], [$ua, 'clinic.visits.store'], [$ua, 'clinic.prescriptions.store'], [$ua, 'clinic.payments.store'], [$ua, 'clinic.schedules.store'], [$ua, 'clinic.slots.close'], [$ua, 'clinic.bookings.store'], [$admin, 'admin.areas.store'], [$admin, 'admin.specialties.store'], [$admin, 'admin.finance.store'], [$admin, 'admin.subscriptions.store'], [$admin, 'admin.notifications.store'], [$admin, 'admin.doctor.store'], [$admin, 'admin.storage.extra.store']];
    $before = rwSnap();
    $bad = [];
    foreach ($cases as [$u, $name]) {
        Cache::flush();
        $res = $this->actingAs($u)->post(route($name), []);
        if ($res->status() >= 500) {
            $bad[] = "$name => ".$res->status();
        }
    }
    if (rwSnap() !== $before) {
        $bad[] = 'data changed';
    }
    expect($bad)->toBe([]);
});
