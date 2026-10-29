<?php

it('loads font awesome as one sri tag and preconnects to cdnjs', function () {
    $src = file_get_contents(base_path('resources/views/home/layout/app.blade.php'));
    expect(preg_match("#<link rel=\"stylesheet\" href=\"https://cdnjs\.cloudflare\.com/ajax/libs/font-awesome/6\.7\.2/css/all\.min\.css\" integrity=\"sha384-[^\"]+\" crossorigin=\"anonymous\">#", $src))->toBe(1);
    expect(str_contains($src, '<link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>'))->toBeTrue();
});

it('serves the heavy public css minified', function (string $f) {
    $src = file_get_contents(public_path($f));
    expect(substr_count($src, "\n"))->toBeLessThan(20);
    expect(str_contains($src, '/*'))->toBeFalse();
})->with(['css/home/test.css', 'css/auth/auth.css', 'css/home/settings.css']);
