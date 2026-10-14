<?php
use Illuminate\Support\Facades\Storage;
test('unsigned PUT to storage is rejected and writes nothing', function () {
    Storage::fake('local');
    $res = $this->call('PUT', '/storage/evil.txt', [], [], [], [], 'pwn');
    expect($res->getStatusCode())->toBeIn([403, 404]);
    Storage::disk('local')->assertMissing('evil.txt');
});
test('PUT with upload=1 but no signature is rejected and writes nothing', function () {
    Storage::fake('local');
    $res = $this->call('PUT', '/storage/evil2.txt?upload=1', [], [], [], [], 'pwn');
    expect($res->getStatusCode())->toBeIn([403, 404]);
    Storage::disk('local')->assertMissing('evil2.txt');
});
test('PUT with tampered signature is rejected', function () {
    Storage::fake('local');
    $res = $this->call('PUT', '/storage/evil3.txt?upload=1&signature=abc', [], [], [], [], 'pwn');
    expect($res->getStatusCode())->toBeIn([403, 404]);
    Storage::disk('local')->assertMissing('evil3.txt');
});