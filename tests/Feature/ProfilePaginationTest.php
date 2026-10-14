<?php

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

test('pgn control profile page renders', function () {
    $u = User::factory()->create(['role'=>'user','email_verified_at'=>now()]);
    $this->actingAs($u)->get('/profile')->assertOk();
});

test('pgn profile jobs and favorites are paginated', function () {
    $u = User::factory()->create(['role'=>'user','email_verified_at'=>now()]);
    $r = $this->actingAs($u)->get('/profile');
    $r->assertOk();
    expect($r->viewData('jobs'))->toBeInstanceOf(LengthAwarePaginator::class);
    expect($r->viewData('favorites'))->toBeInstanceOf(LengthAwarePaginator::class);
    expect($r->viewData('jobs')->perPage())->toBe(50);
});
