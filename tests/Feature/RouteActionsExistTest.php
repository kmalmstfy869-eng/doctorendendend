<?php

use Illuminate\Support\Facades\Route;

it('every controller route points to an existing method', function () {
    $bad = [];
    foreach (Route::getRoutes() as $r) {
        $a = $r->getAction('uses');
        if (! is_string($a) || ! str_contains($a, '@')) {
            continue;
        }
        [$c, $m] = explode('@', $a, 2);
        if (! class_exists($c) || ! method_exists($c, $m)) {
            $bad[] = implode('|', $r->methods()).' '.$r->uri().' => '.$a;
        }
    }
    expect($bad)->toBe([]);
});
