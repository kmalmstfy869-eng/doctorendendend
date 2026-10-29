<?php

it('keeps only the auth header css in the shared layout, in the same cascade slot', function () {
    $l = file_get_contents(base_path('resources/views/home/layout/app.blade.php'));
    expect(str_contains($l, "asset('css/auth/auth.css')"))->toBeFalse();
    expect(substr_count($l, "asset('css/auth/auth-header.css')"))->toBe(1);
    expect(substr_count($l, "@stack('auth_css')"))->toBe(1);
    $t = strpos($l, "asset('css/home/test.css')");
    $h = strpos($l, "asset('css/auth/auth-header.css')");
    $s = strpos($l, "@stack('auth_css')");
    $g = strpos($l, "asset('css/home/settings.css')");
    expect($t < $h && $h < $s && $s < $g)->toBeTrue();
});

it('pushes auth.css from each auth page', function (string $page) {
    $src = file_get_contents(base_path("resources/views/auth/{$page}.blade.php"));
    expect(substr_count($src, "@push('auth_css')"))->toBe(1);
    expect(str_contains($src, "asset('css/auth/auth.css')"))->toBeTrue();
})->with(['confirm-password', 'doctor_register', 'forgot-password', 'login', 'register', 'reset-password', 'verify-email']);

it('keeps the logout and header rules in auth-header.css only', function () {
    $h = file_get_contents(public_path('css/auth/auth-header.css'));
    $a = file_get_contents(public_path('css/auth/auth.css'));
    foreach (['.logout-form', '.header-logout-button', '.header-user'] as $c) {
        expect(str_contains($h, $c))->toBeTrue();
        expect(str_contains($a, $c))->toBeFalse();
    }
    foreach ([$h, $a] as $css) {
        expect(substr_count($css, "\n"))->toBeLessThan(20);
        expect(str_contains($css, '/*'))->toBeFalse();
    }
});

it('renders the auth stylesheet in the same slot on guest auth pages', function (string $url) {
    $res = $this->get($url);
    $res->assertOk();
    $html = $res->getContent();
    $pos = array_map(fn ($x) => strpos($html, $x), ['css/home/test.css', 'css/auth/auth-header.css', 'css/auth/auth.css', 'css/home/settings.css']);
    expect(in_array(false, $pos, true))->toBeFalse();
    expect($pos[0] < $pos[1] && $pos[1] < $pos[2] && $pos[2] < $pos[3])->toBeTrue();
})->with(['/login', '/register', '/forgot-password', '/join_as_doctor']);

it('does not load auth.css on the home page but keeps the header css', function () {
    $res = $this->get('/');
    $res->assertOk();
    $html = $res->getContent();
    expect(str_contains($html, 'css/auth/auth.css'))->toBeFalse();
    expect(str_contains($html, 'css/auth/auth-header.css'))->toBeTrue();
});
