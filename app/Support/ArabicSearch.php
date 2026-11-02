<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class ArabicSearch
{
    private const MAP = [
        "أ" => "ا",
        "إ" => "ا",
        "آ" => "ا",
        "ٱ" => "ا",
        "ى" => "ي",
        "ة" => "ه",
    ];
    public static function normalize(string $value): string
    {
        return strtr($value, self::MAP);
    }

    public static function like(string $term): string
    {
        return '%' . addcslashes(self::normalize($term), '%_\\') . '%';
    }

    public static function column(string $column): string
    {
        $expr = DB::getQueryGrammar()->wrap($column);

        foreach (self::MAP as $from => $to) {
            $expr = "REPLACE({$expr}, '{$from}', '{$to}')";
        }

        return $expr;
    }
}
