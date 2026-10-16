<?php

use Illuminate\Console\Scheduling\CallbackEvent;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Artisan;

// Loads routes/console.php through a normal command, then reads the registered tasks.
function schedEvents(): array
{
    Artisan::call('schedule:list');

    return app(Schedule::class)->events();
}

it('registers the six scheduled tasks', function () {
    expect(schedEvents())->toHaveCount(6);
});

it('runs every scheduled task in-process (no shell, no proc_open)', function () {
    foreach (schedEvents() as $event) {
        expect($event)->toBeInstanceOf(CallbackEvent::class);
    }
});