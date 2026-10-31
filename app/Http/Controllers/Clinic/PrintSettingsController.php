<?php

namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Support\PrescriptionTemplates;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * الطبيب بيتجاب من المستخدم المسجّل دخول فقط، ومفيش أي id بييجي من الـ request،
 * فمستحيل طبيب يغيّر إعدادات طبيب تاني. المساعدين ممنوعين.
 */
class PrintSettingsController extends Controller
{
    public function index(Request $request): View
    {
        $doctor = $this->doctor($request);

        return view('doctor.clinic.setting_print.index', ['doctor' => $doctor]);
    }

    public function update(Request $request): RedirectResponse
    {
        $doctor = $this->doctor($request);

        $data = $request->validate([
            'template' => ['required', 'string', 'max:32', Rule::in(PrescriptionTemplates::available())],
        ]);

        if ($doctor->prescription_template !== $data['template']) {
            $doctor->forceFill(['prescription_template' => $data['template']])->save();

            Log::info('prescription_template_changed', [
                'doctor_id' => $doctor->id,
                'template' => $data['template'],
            ]);
        }

        return back()->with('success', 'تم حفظ تصميم الروشتة.');
    }

    private function doctor(Request $request)
    {
        $user = $request->user();

        abort_unless($user, 403);
        abort_if($user->doctorAssistant, 403);

        $doctor = $user->doctor;
        abort_unless($doctor, 403);

        return $doctor;
    }
}
