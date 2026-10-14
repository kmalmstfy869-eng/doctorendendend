<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\User;

class JobsController extends Controller
{
    /**
     * كل الوظائف.
     */
    public function index()
    {
        return $this->renderList();
    }


    /**
     * وظائف مستخدم معين.
     */
    public function userJobs(User $user)
    {
        return $this->renderList($user);
    }


    /**
     * مصدر واحد للقائمة: لو فيه مستخدم بيفلتر عليه، وبيبعت الإحصائيات الصح.
     */
    private function renderList(?User $user = null)
    {
        $jobs = Job::with('user')
            ->when($user, fn ($q) => $q->where('user_id', $user->id))
            ->orderByRaw("FIELD(status, 'approved', 'pending', 'rejected')")
            ->latest()
            ->paginate(10);

        return view('admin.jobs.index', array_merge(
            [
                'jobs' => $jobs,
                'user' => $user,
            ],
            self::stats($user?->id)
        ));
    }


    /**
     * إحصائيات الوظائف (كلها أو لمستخدم معين) في استعلام واحد.
     */
    public static function stats(?int $userId = null): array
    {
        $counts = Job::query()
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'totalJobsCount'    => (int) $counts->sum(),
            'pendingJobsCount'  => (int) ($counts['pending'] ?? 0),
            'approvedJobsCount' => (int) ($counts['approved'] ?? 0),
            'rejectedJobsCount' => (int) ($counts['rejected'] ?? 0),
        ];
    }


    public function approve(Job $job)
    {
        $job->status = 'approved';
        $job->save();

        return redirect()
            ->back()
            ->with('success', 'تم إضافة الوظيفة بنجاح.');
    }


    public function reject(Job $job)
    {
        $job->status = 'rejected';
        $job->save();

        return redirect()
            ->back()
            ->with('success', 'تم رفض طلب ظهور الوظيفة في الموقع.');
    }


    public function show(Job $job)
    {
        $job->load('user');

        return view('admin.jobs.job_show', compact('job'));
    }


    public function destroy(Job $job)
    {
        $job->delete();

        return back()->with('success', 'تم حذف الوظيفة بنجاح.');
    }
}
