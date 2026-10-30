<?php

namespace App\Support;

final class PrescriptionTemplates
{
    public const DEFAULT = 'classic';

    public const ALL = [
        'classic'   => ['label' => 'Classic Medical',     'ar' => 'كلاسيكي طبي',        'accent' => '#0b4f6c'],
        'modern'    => ['label' => 'Modern Blue',         'ar' => 'عصري أزرق',          'accent' => '#1d4ed8'],
        'minimal'   => ['label' => 'Minimal Clean',       'ar' => 'بسيط هادئ',          'accent' => '#374151'],
        'executive' => ['label' => 'Executive Elegant',   'ar' => 'فاخر أنيق',          'accent' => '#a98b4f'],
        'clinical'  => ['label' => 'Clinical Structured', 'ar' => 'عملي منظم',          'accent' => '#0f766e'],
        'neutral'   => ['label' => 'Specialty Neutral',   'ar' => 'محايد لكل التخصصات', 'accent' => '#475569'],
    ];

    public static function keys(): array
    {
        return array_keys(self::ALL);
    }

    /** القوالب اللي ملف الـ CSS بتاعها موجود فعلاً */
    public static function available(): array
    {
        return array_values(array_filter(
            self::keys(),
            fn (string $k) => is_file(public_path("css/prescriptions/{$k}.css"))
                && view()->exists("components.prescriptions.templates.{$k}")
                && view()->exists("components.prescriptions.headers.{$k}")
                && view()->exists("components.prescriptions.footers.{$k}")
        ));
    }

    public static function resolve(?string $key): string
    {
        return is_string($key) && in_array($key, self::available(), true)
            ? $key
            : self::DEFAULT;
    }
}
