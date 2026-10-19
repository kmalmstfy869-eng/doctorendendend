<?php

namespace App\Support;

use App\Models\Area;
use App\Models\Doctor;
use App\Models\Specialties;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class PublicData
{
    public static function specialties(): Collection
    {
        return Specialties::hydrate(Cache::remember('public:specialties', 3600, fn () => Specialties::orderBy('sort_order')->get()->map->getAttributes()->all()));
    }

    public static function areas(): Collection
    {
        return Area::hydrate(Cache::remember('public:areas', 3600, fn () => Area::select('id', 'name')->get()->map->getAttributes()->all()));
    }

    public static function homeDoctors(): Collection
    {
        $ids = Cache::remember('public:home_doctors', 300, fn () => Doctor::active()->doctors()->orderByPlan()->take(4)->pluck('doctors.id')->all());
        if ($ids === []) {
            return new Collection;
        }

return Doctor::with(['user', 'area', 'specialty', 'rating', 'subscription.plan'])->whereIn('doctors.id', $ids)->get()->sortBy(fn ($d) => array_search($d->id, $ids))->values();
    }

    public static function forgetLookups(): void
    {
        Cache::forget('public:specialties');
        Cache::forget('public:areas');
    }

    public static function forgetHomeDoctors(): void
    {
        Cache::forget('public:home_doctors');
    }
}
