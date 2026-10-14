<?php

use App\Models\BlockedSlot;
use App\Models\Booking;
use App\Models\ClinicSchedule;
use App\Models\Doctor;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

use function Pest\Laravel\post;

it('rejects booking a slot the doctor blocked', function () {
    $user = User::factory()->create();
    $areaId = DB::table('areas')->insertGetId(['name' => 'b1', 'slug' => 'b1']);
    $specId = DB::table('specialties')->insertGetId(['name' => 'b1', 'title' => 'b1', 'logo' => 'x.png', 'slug' => 'b1']);
    $doctor = Doctor::create([
        'user_id' => $user->id, 'area_id' => $areaId, 'specialty_id' => $specId,
        'phone' => '01000000000', 'experience' => '10', 'consultation_price' => 100, 'status' => 'approved',
    ]);
    $plan = Plan::firstOrCreate(['slug' => 'professional'], [
        'name' => 'professional', 'price' => 100, 'description' => 'x', 'duration' => 30, 'features' => [],
    ]);
    Subscription::create([
        'doctor_id' => $doctor->id, 'plan_id' => $plan->id, 'start_date' => now()->subDay(),
        'end_date' => now()->addMonth(), 'status' => 'active', 'price' => 100,
    ]);
    $date = Carbon::now('Africa/Cairo')->addDays(3)->startOfDay();
    ClinicSchedule::create([
        'doctor_id' => $doctor->id, 'day_of_week' => $date->dayOfWeek,
        'start_time' => '09:00', 'end_time' => '12:00', 'slot_duration' => 30, 'is_active' => true,
    ]);
    BlockedSlot::create([
        'doctor_id' => $doctor->id, 'date' => $date->toDateString(),
        'start_time' => '09:00', 'reason' => 'test',
    ]);

    post(route('onlinebooking.store', $doctor), [
        'patient_name' => 'Test Patient', 'patient_phone' => '01012345678',
        'appointment_date' => $date->toDateString(), 'start_time' => '09:00',
    ])->assertSessionHas('error')->assertSessionMissing('success');

    expect(Booking::count())->toBe(0);
});