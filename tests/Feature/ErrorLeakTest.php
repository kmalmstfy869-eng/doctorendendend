<?php

it('elk admin create catch does not expose raw exception message', function () {
    $src = file_get_contents(base_path('app/Http/Controllers/Admin/AdminDoctorCreateController.php'));
    $pos = strrpos($src, 'catch (\Exception $e)');
    expect($pos)->not->toBeFalse();
    $tail = substr($src, $pos);
    expect($tail)->not->toContain('$e->getMessage()');
    expect($tail)->toContain('report($e)');
});

it('elk doctor profile catch hides database exception messages', function () {
    expect(is_subclass_of(\Illuminate\Database\QueryException::class, \PDOException::class))->toBeTrue();
    $src = file_get_contents(base_path('app/Http/Controllers/Doctor/DoctorProfileController.php'));
    expect($src)->toContain('! $e instanceof \PDOException');
});

it('elk swallowed catches report the exception', function () {
    $expected = [
        'Admin/AreaController.php' => 1,
        'Admin/RejectedDoctorsController.php' => 1,
        'Admin/SpecialtyController.php' => 3,
        'Admin/RatingsController.php' => 1,
        'Clinic/PatientNoteController.php' => 2,
        'Clinic/PatientsController.php' => 1,
    ];
    foreach ($expected as $file => $count) {
        $src = file_get_contents(base_path('app/Http/Controllers/' . $file));
        $n = preg_match_all('/catch \((?:\\\\Throwable|\\\\Exception) \$e\) \{\s*report\(\$e\);/', $src);
        expect($n)->toBe($count, $file);
    }
});