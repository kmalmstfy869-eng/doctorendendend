<?php

use App\Models\User;

it('does not send no-store to a guest', function () {
    $res = $this->get('/');
    expect((string) $res->headers->get('Cache-Control'))->not->toContain('no-store');
});

it('sends no-store to a logged in user', function () {
    $res = $this->actingAs(User::factory()->create())->get('/');
    expect((string) $res->headers->get('Cache-Control'))->toContain('no-store');
});