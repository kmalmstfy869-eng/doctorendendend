<?php

function tkRead(string $file): array
{
    return json_decode((string) file_get_contents(base_path($file)), true) ?: [];
}

function tkLockHas(array $list): bool
{
    return in_array('laravel/tinker', array_column($list, 'name'), true);
}

it('control: tinker is still locked somewhere', function () {
    $lock = tkRead('composer.lock');

    expect(tkLockHas($lock['packages'] ?? []) || tkLockHas($lock['packages-dev'] ?? []))->toBeTrue();
});

it('declares tinker as a dev dependency only', function () {
    $c = tkRead('composer.json');

    expect($c['require'])->not->toHaveKey('laravel/tinker');
    expect($c['require-dev'])->toHaveKey('laravel/tinker');
});

it('locks tinker under packages-dev, not packages', function () {
    $lock = tkRead('composer.lock');

    expect(tkLockHas($lock['packages'] ?? []))->toBeFalse();
    expect(tkLockHas($lock['packages-dev'] ?? []))->toBeTrue();
});
