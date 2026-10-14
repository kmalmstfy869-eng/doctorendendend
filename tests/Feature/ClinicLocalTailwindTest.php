<?php

it('tw clinic layout uses local tailwind build not the cdn', function () {
    $src = file_get_contents(resource_path('views/doctor/layouts/app_clinc.blade.php'));
    expect($src)->not->toContain('cdn.tailwindcss.com');
    expect($src)->toContain("asset('css/clinic-tw.css')");
    expect(file_exists(public_path('css/clinic-tw.css')))->toBeTrue();
    expect(filesize(public_path('css/clinic-tw.css')))->toBeGreaterThan(5000);
});

it('tw clinic local css link comes last after all other stylesheets', function () {
    $src = file_get_contents(resource_path('views/doctor/layouts/app_clinc.blade.php'));
    $tw = strpos($src, "asset('css/clinic-tw.css')");
    expect($tw)->not->toBeFalse();
    expect($tw)->toBeGreaterThan(strpos($src, 'css/core/utilities.css'));
    expect($tw)->toBeGreaterThan(strpos($src, 'css/doctor/clinic/style.css'));
    expect($tw)->toBeGreaterThan(strpos($src, 'css/clinic/responsive.css'));
    expect($tw)->toBeGreaterThan(strpos($src, "@stack('extra_style')"));
    expect($tw)->toBeLessThan(strpos($src, '</head>'));
});
