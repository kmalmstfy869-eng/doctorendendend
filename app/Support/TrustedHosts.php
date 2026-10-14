<?php

namespace App\Support;

class TrustedHosts
{
    public static function patterns(?string $list, ?string $appUrl = null): array
    {
        $hosts = [];

        foreach (explode(',', (string) $list) as $item) {
            $item = strtolower(trim($item));

            if ($item !== '' && preg_match('/^[a-z0-9]([a-z0-9.-]*[a-z0-9])?$/', $item)) {
                $hosts[] = $item;
            }
        }

        if ($hosts === []) {
            $fallback = parse_url((string) $appUrl, PHP_URL_HOST);

            if (is_string($fallback) && $fallback !== '') {
                $hosts[] = strtolower($fallback);
            }
        }

        if ($hosts === []) {
            return ['(?!)'];
        }

        return array_values(array_map(
            fn (string $h) => '^' . preg_quote($h) . '$',
            array_unique($hosts)
        ));
    }
}