<?php

test('guest GET jobs.edit redirects to login (not 500)', function () {
    $this->get(route('jobs.edit', 1))->assertRedirect(route('login'));
});

test('guest PUT jobs.update redirects to login', function () {
    $this->put(route('jobs.update', 1), [])->assertRedirect(route('login'));
});

test('guest DELETE jobs.destroy redirects to login', function () {
    $this->delete(route('jobs.destroy', 1))->assertRedirect(route('login'));
});