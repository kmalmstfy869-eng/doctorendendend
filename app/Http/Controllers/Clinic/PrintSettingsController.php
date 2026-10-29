<?php

namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Support\PrescriptionTemplates;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PrintSettingsController extends Controller
{
    public function index(Request $request): View
    {
        $doctor = $request->user()->doctor;
        abort_unless($doctor, 403);

        return view('doctor.clinic.setting_print.index', ['doctor' => $doctor]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'template' => ['required', 'string', Rule::in(PrescriptionTemplates::available())],
        ]);

        $doctor = $request->user()->doctor;
        abort_unless($doctor, 403);

        $doctor->forceFill(['prescription_template' => $data['template']])->save();

        return back()->with('success', 'تم حفظ تصميم الروشتة.');
    }
}
