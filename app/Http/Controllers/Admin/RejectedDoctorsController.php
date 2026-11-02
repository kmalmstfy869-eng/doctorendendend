<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
class RejectedDoctorsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index(Request $request)
    {
        $doctors = Doctor::with([
            'user',
            'area',
            'specialty',
            'subscription',
            'subscription.plan',
        ])
            ->Rejected()
            ->doctors()
            ->search($request->input('search'))
            ->paginate(10)->withQueryString();

            $expiredDoctors = Doctor::doctors()
                ->Rejected()
                ->whereHas('subscription', function ($query) {

                    $query
                        ->whereHas('plan', function ($query) {
                            $query->where('slug', '!=', 'free');
                        })
                        ->where(function ($query) {

                            $query->where('start_date', '>', now())
                                ->orWhere('end_date', '<', now())
                                ->orWhere('status', 'expired');

                        });

                })
                ->count();

            $unsubscribedDoctors = Doctor::doctors()
                ->Rejected()
                ->whereHas('subscription', function ($query) {

                    $query->whereHas('plan', function ($planQuery) {

                        $planQuery->where('slug', 'free');

                    });

                })
                ->count();

        return view(
            'admin.doctors.rejected_doctors',
            compact(
                'doctors',
                'expiredDoctors',
                'unsubscribedDoctors'
            )
        );}




    /**
     * Update the specified resource in storage.
     */
    public function restore(Request $request, Doctor $doctor)
    {

            abort_if($doctor->status !== 'rejected', 404);
            $doctor->status = 'approved';
            $doctor->save();
            if ($doctor->subscription) {
                $doctor->subscription->status = 'active';
                $doctor->subscription->save();
            }

            return redirect()
                ->back()
                ->with(
                    'success',
                    'تم رجوع ظهور الدكتور في الموقع.'
                );
        }

    /**
     * Remove the specified resource from storage.
     */




        public function destroy(Doctor $rejected_doctor)
        {
            abort_if($rejected_doctor->status !== 'rejected', 404);

            try {

                DB::transaction(function () use ($rejected_doctor) {

                    $user = $rejected_doctor->user;

                    $rejected_doctor->delete();

                    $user->delete();


                });

                return redirect()
                    ->back()
                    ->with(
                        'success',
                        'تم حذف الدكتور من الموقع نهائيًا'
                    );

            } catch (\Throwable $e) {
            report($e);

                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'فشل حذف الدكتور، حدث خطأ أثناء عملية الحذف'
                    );
            }
        }

}
