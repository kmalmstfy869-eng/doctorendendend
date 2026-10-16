<?php

use Illuminate\Support\Facades\Storage;

it('builds a local disk', function () {
    $d = Storage::build(['driver' => 'local', 'root' => sys_get_temp_dir()]);
    expect($d)->not->toBeNull();
});

it('builds an s3 disk', function () {
    $d = Storage::build([
        'driver' => 's3',
        'key' => 'x',
        'secret' => 'x',
        'region' => 'us-east-1',
        'bucket' => 'b',
        'endpoint' => 'https://example.invalid',
        'use_path_style_endpoint' => true,
    ]);
    expect($d)->not->toBeNull();
});

it('has the s3 adapter class', function () {
    expect(class_exists(\League\Flysystem\AwsS3V3\AwsS3V3Adapter::class))->toBeTrue();
});