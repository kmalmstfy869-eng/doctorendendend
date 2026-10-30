<?php

namespace App\Support;

use App\Models\Doctor;

final class JsonLd
{
    private const PAGES = [
        'doctors' => ['crumb_doctors', 'doctors.index'],
        'specialties' => ['crumb_specialties', 'specialties.index'],
        'jobs' => ['crumb_jobs', 'jobs.index'],
        'about' => ['crumb_about', 'about'],
        'faq' => ['crumb_faq', 'faq'],
        'contact' => ['crumb_contact', 'contact.index'],
    ];

    public static function url(string $path): string
    {
        return rtrim((string) config('app.url'), '/') . $path;
    }

    public static function breadcrumbs(array $trail): array
    {
        $items = [];
        foreach (array_values($trail) as $i => $crumb) {
            $items[] = [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => (string) $crumb[0],
                'item' => self::url((string) $crumb[1]),
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $items,
        ];
    }

    public static function page(string $key, ?array $leaf = null): array
    {
        [$label, $route] = self::PAGES[$key];
        $trail = [
            [trans('seo.crumb_home', [], 'ar'), route('home', [], false)],
            [trans('seo.' . $label, [], 'ar'), route($route, [], false)],
        ];
        if ($leaf !== null) {
            $trail[] = $leaf;
        }

        return self::breadcrumbs($trail);
    }

    public static function website(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => (string) config('app.name'),
            'url' => self::url('/'),
            'inLanguage' => 'ar',
        ];
    }

    public static function organization(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => (string) config('app.name'),
            'url' => self::url('/'),
            'logo' => self::url('/logo/favicon.png'),
            'description' => 'منصة عربية في مصر للبحث عن الأطباء وقراءة تقييمات المرضى وحجز المواعيد، ونظام لإدارة العيادات.',
            'sameAs' => [
                'https://www.facebook.com/share/1CDpvJ6KVJ/',
            ],
            'contactPoint' => [[
                '@type' => 'ContactPoint',
                'telephone' => '+201093796014',
                'contactType' => 'customer support',
                'areaServed' => 'EG',
                'availableLanguage' => ['ar'],
            ]],
        ];
    }

    public static function doctor(Doctor $doctor, ?string $image = null): array
    {
        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'Physician',
            'name' => (string) ($doctor->user?->name ?? ''),
            'url' => self::url(route('doctors.show', $doctor->id, false)),
        ];

        $spec = (string) ($doctor->specialty?->name ?? '');
        if ($spec !== '') {
            $data['knowsAbout'] = $spec;
        }

        if ($image) {
            $data['image'] = str_starts_with($image, '/') ? self::url($image) : $image;
        }

        $street = trim((string) $doctor->address);
        $locality = (string) ($doctor->area?->name ?? '');
        if ($street !== '' || $locality !== '') {
            $address = ['@type' => 'PostalAddress', 'addressCountry' => 'EG'];
            if ($street !== '') {
                $address['streetAddress'] = $street;
            }
            if ($locality !== '') {
                $address['addressLocality'] = $locality;
            }
            $data['address'] = $address;
        }

        return $data;
    }
}
