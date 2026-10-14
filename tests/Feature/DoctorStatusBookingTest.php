<?php

use App\Models\Booking;
use App\Models\Doctor;

use function Pest\Laravel\post;

it('does not accept an online booking for a doctor who is not approved', function (string $status) {
    [$doctor, $date] = makeBookableDoctor();
    Doctor::whereKey($doctor->id)->update(['status' => $status]);

    post(route('onlinebooking.store', $doctor), bookingPayload($date))
        ->assertSessionHas('error')
        ->assertSessionMissing('success');

    expect(Booking::count())->toBe(0);
})->with(['pending', 'rejected']);

it('still accepts an online booking for an approved doctor', function () {
    [$doctor, $date] = makeBookableDoctor();

    post(route('onlinebooking.store', $doctor), bookingPayload($date))
        ->assertSessionHas('success');

    expect(Booking::count())->toBe(1);
});

it('rejects a non Y-m-d appointment_date and creates no booking', function (string $format) {
    [$doctor, $date] = makeBookableDoctor();
    $odd = $format === 'slash' ? str_replace('-', '/', $date) : $date . ' 09:00:00';

    post(route('onlinebooking.store', $doctor), bookingPayload($odd))
        ->assertSessionMissing('success');

    expect(Booking::count())->toBe(0);
})->with(['slash', 'with time']);

it('still accepts a Y-m-d appointment_date', function () {
    [$doctor, $date] = makeBookableDoctor();

    post(route('onlinebooking.store', $doctor), bookingPayload($date))
        ->assertSessionHas('success');

    expect(Booking::count())->toBe(1);
});