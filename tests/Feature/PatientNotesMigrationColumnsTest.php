<?php

use Illuminate\Support\Facades\File;

it('does not index a column that patient_notes does not have', function () {
    $src = File::get(database_path('migrations/2026_09_22_070541_create_patient_notes_table.php'));

    expect($src)->not->toContain("'phone'");
});

it('keeps the doctor_id and patient_id index', function () {
    $src = File::get(database_path('migrations/2026_09_22_070541_create_patient_notes_table.php'));

    expect($src)->toContain("\$table->index(['doctor_id', 'patient_id']);");
});
