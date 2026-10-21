<?php

test('admin layout versions admin.css link', function () {
    $v = file_get_contents(dirname(__DIR__, 2).'/resources/views/admin/layout/app.blade.php');
    expect($v)->toContain("asset('css/admin/admin.css') }}?v=");
});

test('admin users table wrapper is transparent in dark mode', function () {
    $css = file_get_contents(dirname(__DIR__, 2).'/public/css/admin/admin.css');
    preg_match('/^body\.dark-mode \.users-card \.table-responsive\s*\{([^}]*)\}/m', $css, $m);
    expect($m[1] ?? '')->toContain('background-color: transparent');
});
