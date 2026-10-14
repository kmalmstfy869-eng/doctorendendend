<?php

use function Pest\Laravel\post;

it('blocks login after 20 attempts per minute from one IP', function () {
    foreach (range(1, 20) as $i) {
        post('/login', ['email' => "user{$i}@example.com", 'password' => 'wrong-password']);
    }

    post('/login', ['email' => 'user21@example.com', 'password' => 'wrong-password'])
        ->assertStatus(429);
});

it('still returns a normal error for a single wrong login', function () {
    post('/login', ['email' => 'a@example.com', 'password' => 'wrong-password'])
        ->assertSessionHasErrors('email');
});
