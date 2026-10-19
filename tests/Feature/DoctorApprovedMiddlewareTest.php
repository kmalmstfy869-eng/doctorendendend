<?php

use App\Models\ClinicSchedule;
use App\Models\Doctor;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\DB;

use function Pest\Laravel\actingAs;

function approvedGateDoctor(string $status): User
{
    $user = User::factory()->create(['role' => 'doctor']);
    $areaId = DB::table('areas')->insertGetId(['name' => 'g1', 'slug' => 'g1']);
    $specId = DB::table('specialties')->insertGetId(['name' => 'g1', 'title' => 'g1', 'logo' => 'x.png', 'slug' => 'g1']);

    $doctor = Doctor::create([
        'user_id' => $user->id,
        'area_id' => $areaId,
        'specialty_id' => $specId,
        'phone' => '01000000000',
        'experience' => '10',
        'consultation_price' => 100,
        'status' => $status,
    ]);

    $plan = Plan::create([
        'name' => 'professional',
        'slug' => 'professional',
        'price' => 100,
        'description' => 'x',
        'duration' => 30,
        'features' => [],
    ]);

    Subscription::create([
        'doctor_id' => $doctor->id,
        'plan_id' => $plan->id,
        'start_date' => now()->subDay(),
        'end_date' => now()->addMonth(),
        'status' => 'active',
        'price' => 100,
    ]);

    return $user;
}

it('redirects a pending doctor to the dashboard from approved-only pages', function (string $route) {
    actingAs(approvedGateDoctor('pending'))
        ->get(route($route))
        ->assertRedirect(route('doctor.dashboard'))
        ->assertSessionHas('error');
})->with(['doctor.subscription', 'doctor.stats']);

it('lets an approved doctor open approved-only pages', function (string $route) {
    actingAs(approvedGateDoctor('approved'))
        ->get(route($route))
        ->assertOk();
})->with(['doctor.subscription', 'doctor.stats']);