<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

function phaseDLastMiddleware(string $name): array
{
    $route = Route::getRoutes()->getByName($name);
    return $route ? array_values(array_filter($route->gatherMiddleware(), 'is_string')) : [];
}

function phaseDLastLimit(string $limiter, ?string $routeName = null)
{
    $callback = RateLimiter::limiter($limiter);
    expect($callback)->not->toBeNull();
    $request = Request::create('/x', 'POST');
    if ($routeName) {
        $request->setRouteResolver(fn () => Route::getRoutes()->getByName($routeName));
    }
    return $callback($request);
}

test('doctor.profile.update has the doctor-profile throttle', function () {
    expect(phaseDLastMiddleware('doctor.profile.update'))->toContain('throttle:doctor-profile');
});

test('doctor.notifications.destroy has the doctor-notifications throttle', function () {
    expect(phaseDLastMiddleware('doctor.notifications.destroy'))->toContain('throttle:doctor-notifications');
});

test('doctor.notifications.destroyAll has the doctor-notifications throttle', function () {
    expect(phaseDLastMiddleware('doctor.notifications.destroyAll'))->toContain('throttle:doctor-notifications');
});

test('jobs.update and jobs.destroy have the jobs-manage throttle', function () {
    expect(phaseDLastMiddleware('jobs.update'))->toContain('throttle:jobs-manage');
    expect(phaseDLastMiddleware('jobs.destroy'))->toContain('throttle:jobs-manage');
});

test('doctor-profile limiter is 10 per 10 minutes', function () {
    $l = phaseDLastLimit('doctor-profile', 'doctor.profile.update');
    expect($l->maxAttempts)->toBe(10)->and($l->decaySeconds)->toBe(600);
});

test('doctor-notifications limiter is 60 per minute and destroyAll 10 per minute', function () {
    $one = phaseDLastLimit('doctor-notifications', 'doctor.notifications.destroy');
    $all = phaseDLastLimit('doctor-notifications', 'doctor.notifications.destroyAll');
    expect($one->maxAttempts)->toBe(60)->and($one->decaySeconds)->toBe(60);
    expect($all->maxAttempts)->toBe(10)->and($all->decaySeconds)->toBe(60);
    expect($all->key)->not->toBe($one->key);
});

test('jobs-manage limiter is 20 per 10 minutes', function () {
    $l = phaseDLastLimit('jobs-manage', 'jobs.destroy');
    expect($l->maxAttempts)->toBe(20)->and($l->decaySeconds)->toBe(600);
});

test('jobs.destroy blocks the 21st request, other users unaffected, counter reopens', function () {
    $user = User::factory()->create();
    for ($i = 1; $i <= 20; $i++) {
        $this->actingAs($user)->delete(route('jobs.destroy', 999999))->assertStatus(302);
    }
    $this->actingAs($user)->delete(route('jobs.destroy', 999999))->assertStatus(429);
    $other = User::factory()->create();
    $this->actingAs($other)->delete(route('jobs.destroy', 999999))->assertStatus(302);
    $this->travel(11)->minutes();
    $this->actingAs($user)->delete(route('jobs.destroy', 999999))->assertStatus(302);
});

test('jobs.update blocks the 21st request and counter reopens', function () {
    $user = User::factory()->create();
    for ($i = 1; $i <= 20; $i++) {
        $this->actingAs($user)->put(route('jobs.update', 999999), ['title' => 'x'])->assertStatus(302);
    }
    $this->actingAs($user)->put(route('jobs.update', 999999), ['title' => 'x'])->assertStatus(429);
    $this->travel(11)->minutes();
    $this->actingAs($user)->put(route('jobs.update', 999999), ['title' => 'x'])->assertStatus(302);
});
