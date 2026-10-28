<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreJobRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = Auth::user();

        return $user !== null && $user->email_verified_at !== null;
    }

    /**
     * لو عدد الوظائف فاضي نخليه 1 تلقائيًا
     */
    protected function prepareForValidation(): void
    {
        if (blank($this->input('vacancies'))) {
            $this->merge(['vacancies' => 1]);
        }
    }

    public function rules(): array
    {
        return [

            // ===== إجباري =====
            'title'        => ['required', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'max:255'],
            'category'     => ['required', 'string', 'max:255'],
            'location'     => ['required', 'string', 'max:255'],
            'job_type'     => ['required', 'in:دوام كامل,دوام جزئي,العمل عن بعد'],
            'description'  => ['required', 'string', 'min:20', 'max:5000'],
            'phone'        => ['required', 'regex:/^01[0125][0-9]{8}$/'],

            'application_deadline' => ['required', 'date', 'after_or_equal:today'],

            // ===== اختياري =====
            'qualification' => ['nullable', 'string', 'max:255'],

            'experience' => [
                'nullable',
                'in:أقل من سنة,من سنة إلى 3 سنوات,من 3 إلى 5 سنوات,أكثر من 5 سنوات',
            ],

            'vacancies' => ['nullable', 'integer', 'min:1', 'max:1000'],

            'salary_min' => ['nullable', 'numeric', 'min:0', 'max:4294967295'],
            'salary_max' => ['nullable', 'numeric', 'min:0', 'max:4294967295', 'gte:salary_min'],

            'working_hours' => ['nullable', 'string', 'max:255'],
            'working_days'  => ['nullable', 'string', 'max:255'],

            'whatsapp' => ['nullable', 'regex:/^01[0125][0-9]{8}$/'],
        ];
    }

    public function messages(): array
    {
        return [

            'title.required' => 'من فضلك اكتب اسم الوظيفة.',
            'title.max'      => 'اسم الوظيفة يجب ألا يتجاوز 255 حرفًا.',

            'company_name.required' => 'من فضلك اكتب اسم العيادة أو الجهة.',
            'company_name.max'      => 'الاسم يجب ألا يتجاوز 255 حرفًا.',

            'category.required' => 'من فضلك اكتب مجال الوظيفة.',
            'category.max'      => 'مجال الوظيفة يجب ألا يتجاوز 255 حرفًا.',

            'location.required' => 'من فضلك اكتب عنوان مكان العمل.',
            'location.max'      => 'العنوان يجب ألا يتجاوز 255 حرفًا.',

            'job_type.required' => 'من فضلك اختر نوع الدوام.',
            'job_type.in'       => 'نوع الدوام المختار غير صحيح.',

            'description.required' => 'من فضلك اكتب وصف الوظيفة.',
            'description.min'      => 'وصف الوظيفة يجب أن يكون 20 حرفًا على الأقل.',
            'description.max'      => 'وصف الوظيفة يجب ألا يتجاوز 5000 حرف.',

            'phone.required' => 'من فضلك اكتب رقم الهاتف.',
            'phone.regex'    => 'من فضلك اكتب رقم هاتف مصري صحيح.',

            'application_deadline.required'       => 'من فضلك اختر آخر موعد للتقديم.',
            'application_deadline.date'           => 'تاريخ آخر موعد للتقديم غير صحيح.',
            'application_deadline.after_or_equal' => 'آخر موعد للتقديم يجب أن يكون اليوم أو تاريخًا لاحقًا.',

            'qualification.max' => 'المؤهل يجب ألا يتجاوز 255 حرفًا.',

            'experience.in' => 'مستوى الخبرة المختار غير صحيح.',

            'vacancies.integer' => 'عدد الوظائف يجب أن يكون رقمًا صحيحًا.',
            'vacancies.min'     => 'يجب أن يكون عدد الوظائف وظيفة واحدة على الأقل.',
            'vacancies.max'     => 'عدد الوظائف كبير جدًا.',

            'salary_min.numeric' => 'الحد الأدنى للراتب يجب أن يكون رقمًا.',
            'salary_min.min'     => 'الحد الأدنى للراتب لا يمكن أن يكون أقل من صفر.',
            'salary_min.max'     => 'الحد الأدنى للراتب كبير جدًا.',

            'salary_max.numeric' => 'الحد الأقصى للراتب يجب أن يكون رقمًا.',
            'salary_max.min'     => 'الحد الأقصى للراتب لا يمكن أن يكون أقل من صفر.',
            'salary_max.max'     => 'الحد الأقصى للراتب كبير جدًا.',
            'salary_max.gte'     => 'الحد الأقصى للراتب يجب أن يكون أكبر من أو يساوي الحد الأدنى.',

            'working_hours.max' => 'ساعات العمل طويلة جدًا.',
            'working_days.max'  => 'أيام العمل طويلة جدًا.',

            'whatsapp.regex' => 'من فضلك اكتب رقم واتساب مصري صحيح.',
        ];
    }
}
