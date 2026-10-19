<?php

use App\Http\Controllers\Admin\PatientStorageController;

it('storage quota filters do not use HAVING on non-grouped columns (MySQL 1463)', function () {
    $c = new PatientStorageController;
    $qm = new ReflectionMethod($c, 'quotaQuery');
    $lm = new ReflectionMethod($c, 'limitFilter');

    foreach (['full', 'near', 'attention'] as $mode) {
        $q = $lm->invoke($c, $qm->invoke($c), $mode);
        expect(strtolower($q->toSql()))->not->toContain('having');
    }
});
