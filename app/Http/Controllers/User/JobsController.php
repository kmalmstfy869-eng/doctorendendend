<?php

namespace App\Http\Controllers\User;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;
use App\Http\Requests\StoreJobRequest;

class JobsController extends Controller
{
    public function index(Request $request)
    {
        $page_job = true;

        $q = trim((is_string($request->query('q')) ? $request->query('q') : ''));

        $jobs = Job::with('user')
            ->active()
            ->when($q !== '', function ($query) use ($q) {
                $like = \App\Support\ArabicSearch::like($q);
                $query->where(function ($w) use ($like) {
                    $w->whereRaw(\App\Support\ArabicSearch::column('title') . ' like ?', [$like])
                    ->orWhereRaw(\App\Support\ArabicSearch::column('company_name') . ' like ?', [$like])
                    ->orWhereRaw(\App\Support\ArabicSearch::column('category') . ' like ?', [$like])
                    ->orWhereRaw(\App\Support\ArabicSearch::column('location') . ' like ?', [$like]);
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        if ($request->ajax()) {
            return response()
                ->json([
                    'html'  => view('home.jobs._grid', compact('jobs'))->render(),
                    'count' => $jobs->total(),
                ])
                ->header('Vary', 'X-Requested-With')
                ->header('Cache-Control', 'no-store');
        }

        $totaljobs = $jobs->total();

        return view('home.jobs.jobs', compact('jobs', 'page_job', 'totaljobs'));
    }

    public function create()
    {
        if (!Auth::check()) {
            return redirect()
                ->back()
                ->with('error', 'يجب عليك تسجيل الدخول أولًا 🤷‍♀️');
        }

        return view("home.jobs.create_jobs");
    }

    public function createwithdoctor()
    {
        if (!Auth::check()) {
            return redirect()
                ->back()
                ->with('error', 'يجب عليك تسجيل الدخول أولًا 🤷‍♀️');
        }

        return view("doctor.dashboard.jobs.create_jobs");
    }

    public function store(StoreJobRequest $request)
    {
        $user = Auth::user();

        // الأدمن والمساعد ممنوعين من النشر (عدّل أسماء الـ roles حسب عندك)
        if (in_array($user->role, ['admin', 'assistant'], true)) {
            abort(403);
        }

        try {

            $data = $request->validated();

            $data['user_id'] = Auth::id();

            $data['status'] = 'pending';

            Job::create($data);

            return redirect()
                ->back()
                ->with(
                    'success',
                    'تم إضافة الوظيفة بنجاح، وسيتم مراجعتها من الإدارة قبل نشرها.'
                );

        } catch (\Throwable $e) {
            report($e);

            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    'حدثت مشكلة أثناء إضافة الوظيفة، برجاء المحاولة مرة أخرى أو إخبارنا بالمشكلة.'
                );
        }
    }

    public function show(Job $job)
    {
        $page_job = true;

        $viewer = Auth::user();
        $canSeeAll = $viewer && ($viewer->id === $job->user_id || $viewer->role === 'admin');
        if (! $canSeeAll && ! Job::active()->whereKey($job->id)->exists()) {
            abort(404);
        }

        $job->load("user");

        return view(
            "home.jobs.jobs_details",
            compact("job", "page_job")
        );
    }

    public function showwithdoctor(Job $job)
    {
        $viewer = Auth::user();
        $canSeeAll = $viewer && ($viewer->id === $job->user_id || $viewer->role === 'admin');
        if (! $canSeeAll && ! Job::active()->whereKey($job->id)->exists()) {
            abort(404);
        }

        $job->load("user");

        return view(
            "doctor.dashboard.jobs.job_details",
            compact("job")
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $job = $user->jobs()->findOrFail($id);

        return view('home.jobs.edit_job', compact('job'));
    }

    public function editwithdoctor(string $id)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $job = $user->jobs()->findOrFail($id);

        return view('doctor.dashboard.jobs.edit_job', compact('job'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreJobRequest $request, string $id)
    {
        try {

            /** @var \App\Models\User $user */
            $user = Auth::user();
            $job = $user->jobs()->findOrFail($id);

            $data = $request->validated();

            // أي تعديل على الوظيفة يرجعها للمراجعة
            $data['status'] = 'pending';

            $job->update($data);

            return redirect()
                ->back()
                ->with(
                    'success',
                    'تم تعديل الوظيفة بنجاح، وسيتم مراجعة التعديلات من الإدارة قبل نشرها مرة أخرى.'
                );

        } catch (\Throwable $e) {
            report($e);

            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    'حدثت مشكلة أثناء تعديل الوظيفة، برجاء المحاولة مرة أخرى.'
                );
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {

            /** @var \App\Models\User $user */
            $user = Auth::user();
            $job = $user->jobs()->findOrFail($id);

            $job->delete();

            return redirect()
                ->route($user->role === 'doctor' ? 'doctor.dashboard' : 'profile')
                ->with('success', 'تم حذف الوظيفة بنجاح.');

        } catch (\Throwable $e) {
            report($e);

            return redirect()
                ->back()
                ->with(
                    'error',
                    'حدثت مشكلة أثناء حذف الوظيفة، برجاء المحاولة مرة أخرى.'
                );
        }
    }
}
