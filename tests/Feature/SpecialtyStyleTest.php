<?php

use Illuminate\Support\Facades\DB;

use function Pest\Laravel\get;

const SPS_CSS = 'public/css/public/specialty-page.css';

function spsMakeSpecialty(): void
{
    DB::table('specialties')->insert([
        'name' => 'Cardiology',
        'title' => 'Cardiology clinic',
        'logo' => 'fa-solid fa-tooth',
        'slug' => 'cardiology',
    ]);
}

it('sps control: specialty page answers 200', function () {
    spsMakeSpecialty();
    get('/specialties/cardiology')->assertOk();
});

it('sps page loads its own stylesheet through the styles stack', function () {
    spsMakeSpecialty();
    get('/specialties/cardiology')->assertOk()->assertSee('css/public/specialty-page.css', false);
});

it('sps stylesheet exists and only styles spx- classes', function () {
    $file = base_path(SPS_CSS);
    expect(file_exists($file))->toBeTrue();

    $css = file_get_contents($file);
    expect($css)->not->toContain('@import');

    preg_match_all('/\.([A-Za-z_][\w-]*)/', $css, $m);
    $foreign = array_values(array_filter(
        array_unique($m[1]),
        fn ($c) => $c !== 'dark' && ! str_starts_with($c, 'spx-')
    ));
    expect($foreign)->toBe([]);
});