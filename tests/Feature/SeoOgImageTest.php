<?php

it('keeps the core og tags and canonical', function () {
    $html = view('home.layout._seo')->render();
    expect($html)->toContain('property="og:title"')
        ->and($html)->toContain('property="og:type"')
        ->and($html)->toContain('rel="canonical"');
});

it('ships a 1200x630 og image under 300KB', function () {
    $file = public_path('logo/og-binatabib.jpg');
    expect(file_exists($file))->toBeTrue();
    [$w, $h] = getimagesize($file);
    expect($w)->toBe(1200)->and($h)->toBe(630)->and(filesize($file))->toBeLessThan(300 * 1024);
});

it('points og:image at the branded image', function () {
    $url = asset('logo/og-binatabib.jpg');
    expect(view('home.layout._seo')->render())->toContain('<meta property="og:image" content="' . $url . '">');
});

it('uses the large twitter card with the same image', function () {
    $url = asset('logo/og-binatabib.jpg');
    $html = view('home.layout._seo')->render();
    expect($html)->toContain('<meta name="twitter:card" content="summary_large_image">')
        ->and($html)->toContain('<meta name="twitter:image" content="' . $url . '">');
});

it('declares og image dimensions', function () {
    $html = view('home.layout._seo')->render();
    expect($html)->toContain('<meta property="og:image:width" content="1200">')
        ->and($html)->toContain('<meta property="og:image:height" content="630">');
});