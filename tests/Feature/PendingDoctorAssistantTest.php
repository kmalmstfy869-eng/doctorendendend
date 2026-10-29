<?php

use App\Models\Doctor;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Storage::fake('medical_files'));

function pendAsstSetup(string $role): User
{
    $du = User::factory()->create(['role' => 'doctor', 'email_verified_at' => now()]);
    $n = uniqid();
    $a = DB::table('areas')->insertGetId(['name' => "a$n", 'slug' => "a$n"]);
    $s = DB::table('specialties')->insertGetId(['name' => "s$n", 'title' => "s$n", 'logo' => 'x.png', 'slug' => "s$n"]);
    $d = Doctor::create(['user_id' => $du->id, 'area_id' => $a, 'specialty_id' => $s, 'phone' => '01000000000', 'experience' => '10', 'consultation_price' => 100, 'status' => 'pending']);
    $p = Plan::firstOrCreate(['slug' => 'clinic-system'], ['name' => 'Clinic System', 'price' => 100, 'description' => 'x', 'duration' => 30, 'features' => []]);
    Subscription::create(['doctor_id' => $d->id, 'plan_id' => $p->id, 'start_date' => now()->subDay(), 'end_date' => now()->addMonth(), 'status' => 'active', 'price' => 100]);
    if ($role === 'doctor') {
        return $du;
    }
    $au = User::factory()->create(['role' => 'assistant', 'email_verified_at' => now()]);
    DB::table('doctor_assistants')->insert(['doctor_id' => $d->id, 'user_id' => $au->id, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()]);

    return $au;
}

it('logs out an assistant of a pending doctor with a clear message', function () {
    $au = pendAsstSetup('assistant');
    $r = $this->actingAs($au)->get('/clinic/dashboard');
    $r->assertRedirect(route('login'));
    $this->assertGuest();
    expect(session('error'))->not->toBeEmpty();
});

it('lets the login page load after an assistant of a pending doctor is logged out', function () {
    $au = pendAsstSetup('assistant');
    $this->actingAs($au)->get('/clinic/dashboard');
    $this->get('/login')->assertOk();
});

it('keeps redirecting a pending doctor to the doctor dashboard without logout', function () {
    $du = pendAsstSetup('doctor');
    $r = $this->actingAs($du)->get('/clinic/dashboard');
    $r->assertRedirect(route('doctor.dashboard'));
    $this->assertAuthenticatedAs($du);
});
