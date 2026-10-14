<?php

use function Pest\Laravel\delete;
use function Pest\Laravel\get;
use function Pest\Laravel\post;
use function Pest\Laravel\put;

it('does not expose write routes on public doctors', function () {
    post('/doctors', [])->assertStatus(405);
    put('/doctors/1', [])->assertStatus(405);
    delete('/doctors/1')->assertStatus(405);
    get('/doctors/create')->assertStatus(404);
    get('/doctors/1/edit')->assertStatus(404);
});

it('does not expose write routes on public specialties', function () {
    post('/specialties', [])->assertStatus(405);
    put('/specialties/1', [])->assertStatus(405);
    delete('/specialties/1')->assertStatus(405);
    get('/specialties/create')->assertStatus(404);
    get('/specialties/1/edit')->assertStatus(404);
});

it('still serves the public specialties index', function () {
    get('/specialties')->assertOk();
});