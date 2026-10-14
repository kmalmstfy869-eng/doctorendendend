<?php
test('wa.me links with target _blank have rel noopener', function () {
    $checked = 0;
    foreach (['resources/views/admin/doctors/edit_doctor.blade.php', 'resources/views/home/jobs/jobs_details.blade.php'] as $f) {
        $lines = file(base_path($f));
        foreach ($lines as $i => $line) {
            if (str_contains($line, 'wa.me/')) {
                $block = implode('', array_slice($lines, $i, 3));
                $checked++;
                expect($block)->toContain('target="_blank"');
                expect($block)->toContain('noopener');
            }
        }
    }
    expect($checked)->toBeGreaterThanOrEqual(2);
});