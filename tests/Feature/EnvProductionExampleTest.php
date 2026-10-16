<?php

function envProdParse(): array
{
    $path = base_path('.env.production.example');
    $out = [];

    if (! is_file($path)) {
        return $out;
    }

    foreach (file($path, FILE_IGNORE_NEW_LINES) as $line) {
        $line = trim($line);

        if ($line === '' || str_starts_with($line, '#') || ! str_contains($line, '=')) {
            continue;
        }

        [$k, $v] = explode('=', $line, 2);
        $out[trim($k)] = trim($v, " \t\"'");
    }

    return $out;
}

it('control: the dev env example exists', function () {
    expect(is_file(base_path('.env.example')))->toBeTrue();
});

it('has safe production values', function () {
    $e = envProdParse();

    expect($e)->not->toBe([]);
    expect($e['APP_ENV'] ?? null)->toBe('production');
    expect($e['APP_DEBUG'] ?? null)->toBe('false');
    expect($e['APP_URL'] ?? '')->toStartWith('https://');
    expect($e['APP_LOCALE'] ?? null)->toBe('ar');
    expect($e['APP_NAME'] ?? '')->not->toBe('');
    expect($e['SESSION_SECURE_COOKIE'] ?? null)->toBe('true');
    expect($e['SESSION_ENCRYPT'] ?? null)->toBe('true');
    expect($e['SESSION_DRIVER'] ?? null)->toBe('database');
    expect($e['CACHE_STORE'] ?? null)->toBe('file');
    expect($e['QUEUE_CONNECTION'] ?? null)->toBe('sync');
    expect($e['LOG_STACK'] ?? null)->toBe('daily');
    expect($e['LOG_LEVEL'] ?? null)->toBe('warning');
    expect($e['DB_CONNECTION'] ?? null)->toBe('mysql');
    expect($e['MAIL_MAILER'] ?? null)->toBe('smtp');
    expect($e['MEDICAL_FILES_DRIVER'] ?? null)->toBe('local');
    expect($e['MEDICAL_BACKUP_DRIVER'] ?? null)->toBe('local');
});

it('ships every secret and install-specific key empty', function () {
    $e = envProdParse();

    expect($e)->not->toBe([]);

    $keys = [
        'APP_KEY', 'DB_HOST', 'DB_DATABASE', 'DB_USERNAME', 'DB_PASSWORD',
        'MAIL_HOST', 'MAIL_USERNAME', 'MAIL_PASSWORD', 'MAIL_FROM_ADDRESS',
        'SUPPORT_WHATSAPP', 'VAPID_PUBLIC_KEY', 'VAPID_PRIVATE_KEY',
    ];

    foreach ($keys as $k) {
        expect(array_key_exists($k, $e))->toBeTrue("missing key {$k}");
        expect($e[$k])->toBe('', "{$k} must be empty");
    }

    foreach (array_keys($e) as $k) {
        if (preg_match('/^MEDICAL_(FILES|BACKUP)_(KEY|SECRET|BUCKET|ENDPOINT)$/', $k)) {
            expect($e[$k])->toBe('', "{$k} must be empty");
        }
    }
});
