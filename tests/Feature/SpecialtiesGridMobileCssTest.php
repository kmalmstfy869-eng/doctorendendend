<?php

function refineCss(): string
{
    return str_replace("\r\n", "\n", file_get_contents(public_path('css/public/refine.css')));
}

it('control: refine css keeps the 360px block with the logo rule', function () {
    $css = refineCss();
    expect($css)->toContain('@media (max-width: 360px)')->toContain('.site-logo-text h1');
});

it('specialties grid is not forced to one column at 360px', function () {
    $css = refineCss();
    $tail = substr($css, (int) strrpos($css, '@media (max-width: 360px)'));
    expect($tail)->not->toContain('.specialties-grid');
});
