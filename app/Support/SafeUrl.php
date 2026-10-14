<?php

namespace App\Support;

class SafeUrl
{
    public static function googleMaps(?string $url): ?string
    {
        $url = trim((string) $url);
        if ($url === '' || strlen($url) > 1000) {
            return null;
        }
        $p = parse_url($url);
        if (! $p || strtolower($p['scheme'] ?? '') !== 'https' || isset($p['user']) || isset($p['pass'])) {
            return null;
        }
        $host = strtolower($p['host'] ?? '');
        if (preg_match('/^(www\.|maps\.)?google\.(com|com\.eg)$/', $host) || in_array($host, ['maps.app.goo.gl', 'goo.gl'], true)) {
            return $url;
        }

        return null;
    }

    public static function googleMapsEmbed(?string $url, string $address): ?string
    {
        $url = self::googleMaps($url);
        if ($url === null) {
            return null;
        }
        $p = parse_url($url);
        $host = strtolower($p['host'] ?? '');
        $path = $p['path'] ?? '';
        if (preg_match('/^(www\.)?google\.(com|com\.eg)$/', $host) && str_starts_with($path, '/maps/embed')) {
            return $url;
        }

        return 'https://maps.google.com/maps?q=' . urlencode($address) . '&output=embed';
    }
}