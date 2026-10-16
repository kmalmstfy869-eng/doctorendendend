<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

function migSetup(): array
{
    $base = sys_get_temp_dir().DIRECTORY_SEPARATOR.'mig_'.bin2hex(random_bytes(6));
    foreach (['mig_src', 'mig_dst'] as $n) {
        config(["filesystems.disks.{$n}" => [
            'driver' => 'local',
            'root' => $base.DIRECTORY_SEPARATOR.$n,
            'throw' => true,
        ]]);
    }

    return [$base, Storage::disk('mig_src'), Storage::disk('mig_dst')];
}

function migPath(int $d = 1, int $p = 1, string $ext = 'pdf'): string
{
    return "doctors/{$d}/patients/{$p}/".Str::uuid().".{$ext}";
}

function migRun(array $args = []): array
{
    $exit = Artisan::call('patient-files:migrate-disk', array_merge(['from' => 'mig_src', 'to' => 'mig_dst'], $args));

    return [$exit, Artisan::output()];
}

it('control: temp disks are separate and writable', function () {
    [$base, $src, $dst] = migSetup();
    $p = migPath();
    $src->put($p, 'abc');
    expect($src->exists($p))->toBeTrue();
    expect($dst->exists($p))->toBeFalse();
    File::deleteDirectory($base);
});

it('copies files, keeps the source, and is idempotent on rerun', function () {
    [$base, $src, $dst] = migSetup();
    $a = migPath(1, 1, 'pdf');
    $b = migPath(2, 5, 'jpg');
    $src->put($a, 'hello pdf');
    $src->put($b, 'hello jpg!');

    [$exit, $out] = migRun();
    expect($exit)->toBe(0);
    expect($out)->toContain('copied=2');
    expect($dst->get($a))->toBe('hello pdf');
    expect($dst->get($b))->toBe('hello jpg!');
    expect($src->exists($a))->toBeTrue();
    expect($src->exists($b))->toBeTrue();

    [$exit2, $out2] = migRun();
    expect($exit2)->toBe(0);
    expect($out2)->toContain('copied=0');
    expect($out2)->toContain('skipped=2');
    File::deleteDirectory($base);
});

it('skips an existing destination file with the same size and does not overwrite it', function () {
    [$base, $src, $dst] = migSetup();
    $p = migPath();
    $src->put($p, 'hello');
    $dst->put($p, 'HELLO');

    [$exit, $out] = migRun();
    expect($exit)->toBe(0);
    expect($out)->toContain('skipped=1');
    expect($out)->toContain('copied=0');
    expect($dst->get($p))->toBe('HELLO');
    File::deleteDirectory($base);
});

it('recopies when the destination size differs (interrupted copy)', function () {
    [$base, $src, $dst] = migSetup();
    $p = migPath();
    $src->put($p, 'hello');
    $dst->put($p, 'xx');

    [$exit, $out] = migRun();
    expect($exit)->toBe(0);
    expect($out)->toContain('copied=1');
    expect($dst->get($p))->toBe('hello');
    File::deleteDirectory($base);
});

it('dry-run copies nothing and reports what it would copy', function () {
    [$base, $src, $dst] = migSetup();
    $same = migPath(1, 1);
    $new = migPath(1, 2);
    $src->put($same, 'aaa');
    $dst->put($same, 'aaa');
    $src->put($new, 'bbbb');

    [$exit, $out] = migRun(['--dry-run' => true]);
    expect($exit)->toBe(0);
    expect($out)->toContain('would_copy=1');
    expect($out)->toContain('would copy:');
    expect($dst->exists($new))->toBeFalse();
    File::deleteDirectory($base);
});

it('ignores files that are not patient file paths', function () {
    [$base, $src, $dst] = migSetup();
    $ok = migPath();
    $src->put($ok, 'data');
    $src->put('.gitignore', '*');
    $src->put('notes.txt', 'x');

    [$exit, $out] = migRun();
    expect($exit)->toBe(0);
    expect($out)->toContain('copied=1');
    expect($out)->toContain('ignored=2');
    expect($dst->exists($ok))->toBeTrue();
    expect($dst->exists('notes.txt'))->toBeFalse();
    expect($dst->exists('.gitignore'))->toBeFalse();
    File::deleteDirectory($base);
});

it('fails when from and to are the same disk', function () {
    [$base] = migSetup();
    [$exit] = migRun(['to' => 'mig_src']);
    expect($exit)->toBe(1);
    File::deleteDirectory($base);
});

it('fails on an unknown disk', function () {
    [$base] = migSetup();
    [$exit] = migRun(['to' => 'no_such_disk_xyz']);
    expect($exit)->toBe(1);
    File::deleteDirectory($base);
});
