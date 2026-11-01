<?php

namespace App\Http\Controllers\Admin;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use App\Models\Subscription;
use App\Models\Plan;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Http\Requests\UpdateDoctor;
use App\Http\Requests\SubscribeDoctor;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DoctorController extends Controller
{
    /**
     * حفظ الصورة بصيغة WebP وإرجاع المسار
     */
    private function saveWebpImage($file, string $folder): string
    {
        Storage::disk('public')->makeDirectory($folder);

        $manager = new ImageManager(new Driver());

        $image = $manager->decode($file->getPathname());

        $image->scaleDown(width: 2000);

        $path = $folder . '/' . uniqid() . '.webp';

        $image->save(storage_path('app/public/' . $path), quality: 80);

        return $path;
    }

    public function edit(Request $request, Doctor $doctor)
    {
        $doctor->load([
            'user',
            'specialty',
            'area',
            'subscription.plan',
        ]);

        $specialties = DB::table('specialties')
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        $areas = DB::table('areas')
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        $plans = Plan::where('slug', '!=', 'free')
            ->orderBy('sort_order')
            ->get();

        $showSubscriptionForm = $request->boolean('subscribe');

        $subscription = $doctor->subscription;

        $isFreeSubscription =
            $subscription
            && $subscription->plan
            && $subscription->plan->slug === 'free';

        $isCurrentlySubscribed = Doctor::subscribed()
            ->whereKey($doctor->id)
            ->exists();

        $hasPreviousSubscription =
            $subscription
            && !$isFreeSubscription;

        return view(
            'admin.doctors.edit_doctor',
            compact(
                'doctor',
                'plans',
                'specialties',
                'areas',
                'subscription',
                'showSubscriptionForm',
                'isFreeSubscription',
                'isCurrentlySubscribed',
                'hasPreviousSubscription'
            )
        );
    }

    public function update(UpdateDoctor $request, Doctor $doctor)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $doctor, $validated) {

            $doctor->user->update([
                'name' => $validated['name'],
            ]);

            // ملحوظة: services و google_maps_url مش هنا
            // لأنهم موجودين في فورم الاشتراك فقط
            $doctor->update([
                'specialty_id'       => $validated['specialty_id'],
                'area_id'            => $validated['area_id'],
                'phone'              => $validated['phone'] ?? null,
                'whatsapp'           => $validated['whatsapp'] ?? null,
                'experience'         => $validated['experience'] ?? null,
                'consultation_price' => $validated['consultation_price'] ?? null,
                'clinic_name'        => $validated['clinic_name'] ?? null,
                'address'            => $validated['address'] ?? null,
                'working_hours'      => $validated['working_hours'] ?? null,
                'bio'                => $validated['bio'] ?? null,
            ]);

            if ($request->hasFile('doctor_image')) {

                $oldDoctorImage = $doctor->doctor_image;

                $path = $this->saveWebpImage(
                    $request->file('doctor_image'),
                    'image_doctors'
                );

                $doctor->update([
                    'doctor_image' => $path,
                ]);

                if (!empty($oldDoctorImage) && $oldDoctorImage !== $path) {
                    Storage::disk('public')->delete($oldDoctorImage);
                }
            }
        });

        return redirect()
            ->back()
            ->with('success', 'تم تعديل بيانات الدكتور في الموقع.');
    }

    public function subscribe(SubscribeDoctor $request, Doctor $doctor)
    {
        $validated = $request->validated();

        $plan = Plan::findOrFail($validated['plan_id']);

        if ($plan->slug === 'free') {
            return back()
                ->withErrors([
                    'plan_id' => 'لا يمكن إضافة الباقة المجانية من هنا.',
                ])
                ->withInput();
        }

        DB::transaction(function () use ($request, $validated, $plan, $doctor) {

            $startDate = Carbon::parse($validated['start_date']);

            $endDate = (clone $startDate)->addDays($plan->duration);

            $services = null;

            if (!empty($validated['services'])) {
                $services = collect(
                    preg_split('/\r\n|\r|\n/', $validated['services'])
                )
                    ->map(fn ($service) => trim($service))
                    ->filter()
                    ->values()
                    ->toArray();
            }

            $doctorImage = $doctor->doctor_image;
            $oldDoctorImage = $doctor->doctor_image;
            $newDoctorImageUploaded = false;

            if ($request->hasFile('doctor_image')) {
                $doctorImage = $this->saveWebpImage(
                    $request->file('doctor_image'),
                    'image_doctors'
                );
                $newDoctorImageUploaded = true;
            }

            $clinicImages = $doctor->clinic_images ?? [];

            if ($request->hasFile('clinic_images')) {
                foreach ($request->file('clinic_images') as $image) {
                    $clinicImages[] = $this->saveWebpImage(
                        $image,
                        'clinic_images'
                    );
                }
            }

            if ($request->filled('delete_clinic_images')) {

                foreach ($request->delete_clinic_images as $clinic_image) {

                    Storage::disk('public')->delete($clinic_image);

                    $key = array_search($clinic_image, $clinicImages);

                    if ($key !== false) {
                        unset($clinicImages[$key]);
                    }
                }

                $clinicImages = array_values($clinicImages);
            }

            $doctor->update([
                'doctor_image'    => $doctorImage,
                'google_maps_url' => $validated['google_maps_url'] ?? null,
                'services'        => $services,
                'clinic_images'   => $clinicImages,
            ]);

            if (
                $newDoctorImageUploaded
                && !empty($oldDoctorImage)
                && $oldDoctorImage !== $doctorImage
            ) {
                Storage::disk('public')->delete($oldDoctorImage);
            }

            Subscription::updateOrCreate(
                ['doctor_id' => $doctor->id],
                [
                    'plan_id'    => $plan->id,
                    'start_date' => $startDate,
                    'end_date'   => $endDate,
                    'price'      => $validated['price'],
                    'status'     => 'active',
                ]
            );
        });

        return redirect()
            ->back()
            ->with('success', 'تم حفظ بيانات الاشتراك بنجاح.');
    }

    public function cancelSubscription(Doctor $doctor)
    {
        $subscription = $doctor->subscription;

        if (!$subscription) {
            return back()
                ->withErrors([
                    'subscription' => 'الطبيب لا يملك اشتراكًا.',
                ]);
        }

        $subscription->status = 'expired';

        $subscription->save();

        return redirect()
            ->route('admin.doctor.edit', ['doctor' => $doctor->id])
            ->with('success', 'تم حذف اشتراك الدكتور في الموقع.');
    }

    public function deleteImage(Doctor $doctor)
    {
        if ($doctor->doctor_image) {

            Storage::disk('public')->delete($doctor->doctor_image);

            $doctor->update([
                'doctor_image' => null,
            ]);
        }

        return back()->with('success', 'تم حذف صورة الطبيب بنجاح.');
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->status = 'rejected';

        $doctor->subscription?->update(['status' => 'expired']);

        $doctor->save();

        return redirect()
            ->back()
            ->with('success', 'تم حذف ظهور الدكتور في الموقع.');
    }
}
