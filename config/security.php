<?php

use App\Support\TrustedHosts;

return [
    'trusted_hosts' => TrustedHosts::patterns(
        env('TRUSTED_HOSTS'),
        env('APP_URL', 'http://localhost')
    ),
];