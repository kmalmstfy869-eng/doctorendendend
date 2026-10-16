<?php

it('control: primary and backup disks are still defined', function () {
    expect(config('filesystems.disks.medical_files'))->toBeArray();
    expect(config('filesystems.disks.medical_files_backup'))->toBeArray();
});

it('defines an always-local twin for the primary medical disk', function () {
    $d = config('filesystems.disks.medical_files_local');
    expect($d)->toBeArray();
    expect($d['driver'])->toBe('local');
    expect($d['throw'])->toBeTrue();
});

it('defines an always-local twin for the backup medical disk', function () {
    $d = config('filesystems.disks.medical_files_backup_local');
    expect($d)->toBeArray();
    expect($d['driver'])->toBe('local');
    expect($d['throw'])->toBeTrue();
});

it('points the local twins at the local folders, outside public', function () {
    $a = str_replace('\\', '/', (string) config('filesystems.disks.medical_files_local.root'));
    $b = str_replace('\\', '/', (string) config('filesystems.disks.medical_files_backup_local.root'));
    expect($a)->toEndWith('/storage/app/medical-files');
    expect($b)->toEndWith('/storage/app/medical-files-backup');
    expect($a)->not->toContain('/public');
    expect($b)->not->toContain('/public');
});
