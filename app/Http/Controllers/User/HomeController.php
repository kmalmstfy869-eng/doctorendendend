<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\SiteVisitStat;
use App\Services\SiteVisitTracker;
use App\Support\PublicData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request, SiteVisitTracker $tracker)
    {
        $tracker->record(SiteVisitStat::HOME, $request);
        $favoriteIds = $request->user()
            ? $request->user()->favoriteDoctors()->pluck('doctors.id')->all()
            : [];
        $specialties = PublicData::specialties()->take(4);

        $areas = PublicData::areas();

        $doctors = PublicData::homeDoctors();

        return view(
            'home.index',
            compact('specialties', 'doctors', 'areas', 'favoriteIds')
        );
    }

    public function profileuser(Request $request): View
    {
        $user = $request->user();

        $jobs = $user->jobs()
            ->latest()->paginate(50, ['*'], 'jobs_page')->withQueryString();

        $favorites = $user->favoriteDoctors()
            ->with(['user', 'area', 'specialty', 'rating', 'subscription.plan'])
            ->active()
            ->doctors()
            ->latest('favorites.created_at')->paginate(50, ['*'], 'fav_page')->withQueryString();

        return view('home.profile.profile', [
            'user' => $user,
            'jobs' => $jobs,
            'link' => 'home',
            'favorites' => $favorites,
            'favoriteIds' => $favorites->getCollection()->pluck('id')->all(),
        ]);
    }
}
