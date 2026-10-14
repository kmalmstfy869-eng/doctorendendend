<?php

use App\Models\Booking;
use App\Models\ClinicSchedule;
use App\Models\Doctor;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

use function Pest\Laravel\post;

function makeBookableDoctor(): array
{
    $user = User::factory()->create();
    $areaId = DB::table('areas')->insertGetId(['name' => 'a1', 'slug' => 'a1']);
    $specId = DB::table('specialties')->insertGetId(['name' => 's1', 'title' => 's1', 'logo' => 'x.png', 'slug' => 's1']);

    $doctor = Doctor::create([
        'user_id' => $user->id,
        'area_id' => $areaId,
        'specialty_id' => $specId,
        'phone' => '01000000000',
        'experience' => '10',
        'consultation_price' => 100,
        'status' => 'approved',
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

    $date = Carbon::now('Africa/Cairo')->addDays(3)->startOfDay();

    ClinicSchedule::create([
        'doctor_id' => $doctor->id,
        'day_of_week' => $date->dayOfWeek,
        'start_time' => '09:00',
        'end_time' => '12:00',
        'slot_duration' => 30,
        'is_active' => true,
    ]);

    return [$doctor, $date->toDateString()];
}

function bookingPayload(string $date, string $phone = '01012345678', string $time = '09:00'): array
{
    return [
        'patient_name' => 'Test Patient',
        'patient_phone' => $phone,
        'appointment_date' => $date,
        'start_time' => $time,
    ];
}

it('lets a guest book a free slot', function () {
    [$doctor, $date] = makeBookableDoctor();

    post(route('onlinebooking.store', $doctor), bookingPayload($date))
        ->assertSessionHas('success');

    expect(Booking::count())->toBe(1);
});

it('rejects a slot that is already booked and does not create a second booking', function () {
    [$doctor, $date] = makeBookableDoctor();

    post(route('onlinebooking.store', $doctor), bookingPayload($date));

    post(route('onlinebooking.store', $doctor), bookingPayload($date, '01112345678'))
        ->assertSessionHas('error')
        ->assertSessionMissing('success');

    expect(Booking::count())->toBe(1);
});

function slotBooking($doctor, string $date, string $status, string $phone = '01234567890')
{
    return Booking::create([
        'doctor_id' => $doctor->id,
        'patient_name' => 'Old',
        'patient_phone' => $phone,
        'booking_type' => 'online',
        'appointment_date' => $date,
        'start_time' => '09:00',
        'status' => $status,
    ]);
}

it('slot lifecycle: a slot held by an active booking is still rejected', function (string $status) {
    [$doctor, $date] = makeBookableDoctor();
    slotBooking($doctor, $date, $status);

    post(route('onlinebooking.store', $doctor), bookingPayload($date))
        ->assertSessionHas('error')
        ->assertSessionMissing('success');

    expect(Booking::count())->toBe(1);
})->with(['pending', 'confirmed', 'in_progress']);

it('slot lifecycle: a cancelled, completed or no_show booking frees the slot', function (string $status) {
    [$doctor, $date] = makeBookableDoctor();
    slotBooking($doctor, $date, $status);

    post(route('onlinebooking.store', $doctor), bookingPayload($date))
        ->assertSessionHas('success');

    expect(Booking::count())->toBe(2);
    expect(Booking::where('status', 'pending')->count())->toBe(1);
})->with(['cancelled', 'completed', 'no_show']);

it('slot lifecycle: cancelling an active booking frees its slot', function () {
    [$doctor, $date] = makeBookableDoctor();

    post(route('onlinebooking.store', $doctor), bookingPayload($date))
        ->assertSessionHas('success');

    Booking::first()->update(['status' => 'cancelled']);

    post(route('onlinebooking.store', $doctor), bookingPayload($date, '01112345678'))
        ->assertSessionHas('success');

    expect(Booking::count())->toBe(2);
});

it('slot lifecycle: the database refuses two active bookings on one slot', function () {
    [$doctor, $date] = makeBookableDoctor();
    slotBooking($doctor, $date, 'confirmed');

    expect(fn () => slotBooking($doctor, $date, 'pending', '01199999999'))
        ->toThrow(\Illuminate\Database\QueryException::class);

    expect(Booking::count())->toBe(1);
});

it('slot lifecycle: many cancelled bookings can share one slot', function () {
    [$doctor, $date] = makeBookableDoctor();
    slotBooking($doctor, $date, 'cancelled');
    slotBooking($doctor, $date, 'no_show', '01199999999');
    slotBooking($doctor, $date, 'completed', '01188888888');

    expect(Booking::count())->toBe(3);
});

it('slot lifecycle: active_slot follows the status', function () {
    [$doctor, $date] = makeBookableDoctor();
    $b = slotBooking($doctor, $date, 'pending');
    expect((int) $b->fresh()->active_slot)->toBe(1);

    $b->update(['status' => 'cancelled']);
    expect($b->fresh()->active_slot)->toBeNull();

    $b->update(['status' => 'confirmed']);
    expect((int) $b->fresh()->active_slot)->toBe(1);
});

it('rejects a guest rating and saves nothing', function () {
    [$doctor] = makeBookableDoctor();

    post('/ratings', ['doctor_id' => $doctor->id, 'rating' => 5, 'comment' => 'nice doctor'])
        ->assertSessionHas('error');

    expect(\App\Models\Rating::count())->toBe(0);
});

it('lets a user rate a doctor once only', function () {
    [$doctor] = makeBookableDoctor();
    $u = User::factory()->create(['role' => 'user']);
    $payload = ['doctor_id' => $doctor->id, 'rating' => 5, 'comment' => 'nice doctor'];

    \Pest\Laravel\actingAs($u)->post('/ratings', $payload)->assertSessionHas('success');
    \Pest\Laravel\actingAs($u)->post('/ratings', $payload)->assertSessionHas('error');

    expect(\App\Models\Rating::count())->toBe(1);
});

it('rejects a non-standard appointment_date and creates no booking', function () {
    [$doctor] = makeBookableDoctor();

    post(route('onlinebooking.store', $doctor), bookingPayload('+3 days'));

    expect(Booking::count())->toBe(0);
});


it('does not let contact messages consume the booking throttle', function () {
    [$doctor, $date] = makeBookableDoctor();

    foreach (range(1, 6) as $i) {
        post('/contact', ['name' => 'x', 'message' => 'this is a long enough message']);
    }

    post(route('onlinebooking.store', $doctor), bookingPayload($date))
        ->assertSessionHas('success');

    expect(Booking::count())->toBe(1);
});

it('still throttles contact after 5 messages', function () {
    foreach (range(1, 5) as $i) {
        post('/contact', ['name' => 'x', 'message' => 'this is a long enough message']);
    }

    expect(\App\Models\ContactMessage::count())->toBe(5);

    post('/contact', ['name' => 'x', 'message' => 'this is a long enough message']);

    expect(\App\Models\ContactMessage::count())->toBe(5);
});
