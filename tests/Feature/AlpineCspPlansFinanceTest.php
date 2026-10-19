<?php

function alpPfRead(string $rel): string
{
    return (string) file_get_contents(dirname(__DIR__, 2).'/'.$rel);
}

it('has no expression the CSP build rejects in the plans and finance pages', function () {
    $src = alpPfRead('resources/views/admin/plans/index.blade.php').alpPfRead('resources/views/admin/finance/index.blade.php');
    preg_match_all('/(?<=\s)(?:x-[a-z.:-]+|@[a-z.:-]+|:[a-z-]+)="([^"]*)"/', $src, $m);
    expect(array_values(array_filter($m[1], fn ($e) => preg_match('/\b(Math|Number|String|JSON|Boolean|parseInt|undefined|document|window|console)\b|=>|`|\.\.\.|;|\bif\s*\(|\.[A-Za-z_]\w*\s*=(?!=)|\(\s*\w+\s*,\s*\w+\s*\)\s+in\b/', $e) === 1)))->toBe([]);
});

it('registers the plans and finance components through Alpine.data with bare names', function () {
    $plans = alpPfRead('resources/views/admin/plans/index.blade.php');
    $fin = alpPfRead('resources/views/admin/finance/index.blade.php');
    $pjs = alpPfRead('public/js/admin/plans.js');
    $fjs = alpPfRead('public/js/admin/finance.js');
    foreach (['apPlanTier', 'apPlanOrder'] as $n) {
        expect($plans)->toContain('x-data="'.$n.'"')->not->toContain($n.'()');
        expect($pjs)->toContain("Alpine.data('".$n."'");
    } expect($fin)->toContain('x-data="apFinance"')->not->toContain('apFinance()');
    expect($fjs)->toContain("Alpine.data('apFinance'");
    expect($pjs.$fjs)->toContain('alpine:init');
});

it('passes raw dataset text to the plan edit event and parses it in the receiver', function () {
    $plans = alpPfRead('resources/views/admin/plans/index.blade.php');
    expect($plans)->not->toContain('JSON.parse')->not->toContain('x-model="prices[')->not->toContain('prices[pl.id]')->not->toContain('x-model="f.text"');
    expect(alpPfRead('public/js/admin/plans.js'))->toContain("typeof p === 'string'");
});
