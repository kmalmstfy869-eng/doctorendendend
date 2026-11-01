<?php

namespace App\Support;

final class PrescriptionTemplates
{
    public const DEFAULT = 'classic';

    public const ALL = [
        'classic'   => ['label' => 'Classic Medical',     'ar' => 'كلاسيكي طبي',        'accent' => '#0b4f6c', 'group' => 'general'],
        'modern'    => ['label' => 'Modern Blue',         'ar' => 'عصري أزرق',          'accent' => '#1d4ed8', 'group' => 'general'],
        'minimal'   => ['label' => 'Minimal Clean',       'ar' => 'بسيط هادئ',          'accent' => '#374151', 'group' => 'general'],
        'executive' => ['label' => 'Executive Elegant',   'ar' => 'فاخر أنيق',          'accent' => '#a98b4f', 'group' => 'general'],
        'clinical'  => ['label' => 'Clinical Structured', 'ar' => 'عملي منظم',          'accent' => '#0f766e', 'group' => 'general'],
        'neutral'   => ['label' => 'Specialty Neutral',   'ar' => 'محايد لكل التخصصات', 'accent' => '#475569', 'group' => 'general'],
        'dental'    => ['label' => 'Dental',              'ar' => 'أسنان',              'accent' => '#12a4a0', 'group' => 'specialty'],
        'eyes'      => ['label' => 'Eye Care',            'ar' => 'عيون',               'accent' => '#1d3a6b', 'group' => 'specialty'],
        'women'     => ['label' => 'Women & Obstetrics',  'ar' => 'نساء وتوليد',        'accent' => '#b4527a', 'group' => 'specialty'],
        'ortho'     => ['label' => 'Orthopedics',         'ar' => 'عظام',               'accent' => '#e8590c', 'group' => 'specialty'],
        'surgery'   => ['label' => 'Surgery',             'ar' => 'جراحة',              'accent' => '#15803d', 'group' => 'specialty'],
        'ent'       => ['label' => 'ENT',                 'ar' => 'أنف وأذن وحنجرة',    'accent' => '#7c3aed', 'group' => 'specialty'],
    ];
    public static function keys(): array
    {
        return array_keys(self::ALL);
    }

    /** القوالب اللي كل أجزائها موجودة فعلاً */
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
