<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Specialties;
use Illuminate\Http\Request;

class SpecialtyController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((is_string($request->query('q')) ? $request->query('q') : ''));

        $Specialties = Specialties::orderBy('sort_order')
            ->when($q !== '', function ($query) use ($q) {
                $like = \App\Support\ArabicSearch::like($q);
                $query->where(function ($w) use ($like) {
                    $w->whereRaw(\App\Support\ArabicSearch::column('name') . ' like ?', [$like])
                      ->orWhereRaw(\App\Support\ArabicSearch::column('title') . ' like ?', [$like]);
                });
            })
            ->paginate(12)
            ->withQueryString();

    if ($request->ajax()) {
        return response()
            ->json([
                'html'  => view('home.specialty._grid', compact('Specialties'))->render(),
                'count' => $Specialties->total(),
            ])
            ->header('Vary', 'X-Requested-With')
            ->header('Cache-Control', 'no-store');
    }

        return view('home.specialty.specialty', compact('Specialties'));
    }

public function show(Request $request, string $slug)
{
    $specialty = Specialties::where('slug', $slug)->firstOrFail();

    $favoriteIds = $request->user()
        ? $request->user()->favoriteDoctors()->pluck('doctors.id')->all()
        : [];

    $areas = Area::select('id', 'name')->orderBy('name')->get();

    // ---- تنظيف المدخلات ----
    $q = is_string($request->query('q')) ? trim(mb_substr($request->query('q'), 0, 60)) : '';

    $rawArea = $request->query('area');
    $areaId = (is_string($rawArea) && ctype_digit($rawArea) && $areas->contains('id', (int) $rawArea))
        ? (int) $rawArea
        : null;

    $sort = $request->query('sort') === 'price' ? 'price' : 'default';

    $rawPage = $request->query('page');
    $page = (is_string($rawPage) && ctype_digit($rawPage) && (int) $rawPage > 0)
        ? min((int) $rawPage, 10000)
        : 1;

    $doctors = \App\Models\Doctor::with(['user', 'area', 'specialty', 'rating', 'subscription.plan'])
        ->orderByPlan()
        ->active()
        ->doctors()
        ->where('doctors.specialty_id', $specialty->id)
        ->when($areaId, fn ($query) => $query->where('doctors.area_id', $areaId))
        ->when($q !== '', function ($query) use ($q) {
            $like = \App\Support\ArabicSearch::like($q);
            $query->whereHas('user', fn ($u) => $u->whereRaw(\App\Support\ArabicSearch::column('name') . ' like ?', [$like]));
        })
        ->when($sort === 'price', fn ($query) => $query->reorder()->orderBy('doctors.consultation_price', 'asc'))
        ->paginate(12, ['*'], 'page', $page)
        ->withQueryString();

    if ($request->ajax()) {
        return response()
            ->json([
                'html'  => view('home.doctors._grid', compact('doctors', 'favoriteIds'))->render(),
                'count' => $doctors->total(),
            ])
            ->header('Vary', 'X-Requested-With')
            ->header('Cache-Control', 'no-store');
    }

    if ($doctors->currentPage() > 1 && $doctors->isEmpty()) {
        abort(404);
    }

    $isFiltered = $q !== '' || $areaId !== null || $sort !== 'default';

    return view('home.specialty.show', compact(
        'specialty', 'doctors', 'areas', 'favoriteIds', 'areaId', 'q', 'sort', 'isFiltered'
    ));
}
}
