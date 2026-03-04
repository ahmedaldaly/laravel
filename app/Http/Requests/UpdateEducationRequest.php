<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEducationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'currently_studying' => $this->has('currently_studying') ? 1 : 0,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'institution_name' => 'required|array',
            'institution_name.ar' => 'required|string|max:255',
            'institution_name.en' => 'nullable|string|max:255',

            'degree' => 'required|array',
            'degree.ar' => 'required|string|max:255',
            'degree.en' => 'nullable|string|max:255',

            'field_of_study' => 'required|array',
            'field_of_study.ar' => 'required|string|max:255',
            'field_of_study.en' => 'nullable|string|max:255',

            'grade' => 'nullable|array',
            'grade.ar' => 'nullable|string|max:50',
            'grade.en' => 'nullable|string|max:50',

            'description' => 'nullable|array',
            'description.ar' => 'nullable|string|max:2000',
            'description.en' => 'nullable|string|max:2000',

            'location' => 'nullable|array',
            'location.ar' => 'nullable|string|max:255',
            'location.en' => 'nullable|string|max:255',

            'start_date' => 'required|date|before_or_equal:today',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'currently_studying' => 'boolean',
            
            'activities' => 'nullable|array',
            'activities.*' => 'string|max:255',
            'achievements' => 'nullable|array',
            'achievements.*' => 'string|max:255',
            
            'institution_website' => 'nullable|url|max:255',
            'institution_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:1024',
            'certificate_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'degree_type' => 'required|string|max:100', // removed 'in:...' to allow flexibility as per DB change
            'certificate_url' => 'nullable|url|max:255',
            'position' => 'nullable|integer|min:1',
            'status' => 'required|in:active,inactive',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'institution_name.required' => 'اسم المؤسسة التعليمية مطلوب',
            'institution_name.ar.required' => 'اسم المؤسسة باللغة العربية مطلوب',
            'degree.required' => 'الدرجة العلمية مطلوبة',
            'degree.ar.required' => 'الدرجة العلمية باللغة العربية مطلوبة',
            'field_of_study.required' => 'مجال الدراسة مطلوب',
            'field_of_study.ar.required' => 'مجال الدراسة باللغة العربية مطلوب',
            
            'start_date.required' => 'تاريخ البداية مطلوب',
            'start_date.before_or_equal' => 'تاريخ البداية يجب أن يكون اليوم أو قبله',
            'end_date.after_or_equal' => 'تاريخ النهاية يجب أن يكون بعد تاريخ البداية',
            
            'description.ar.max' => 'الوصف بالعربية يجب ألا يتجاوز 2000 حرف',
            'description.en.max' => 'الوصف بالإنجليزية يجب ألا يتجاوز 2000 حرف',
            
            'institution_website.url' => 'رابط موقع المؤسسة غير صحيح',
            'institution_logo.image' => 'يجب أن يكون الملف صورة',
            'institution_logo.mimes' => 'يجب أن تكون الصورة من نوع: jpeg, png, jpg, gif, webp',
            'institution_logo.max' => 'حجم الصورة يجب ألا يتجاوز 1 ميجابايت',
            'certificate_image.image' => 'الملف يجب أن يكون صورة',
            'certificate_image.mimes' => 'يجب أن تكون الصورة من نوع: jpeg, png, jpg, gif, webp',
            'certificate_image.max' => 'حجم صورة الشهادة يجب ألا يتجاوز 2 ميجابايت',
            
            'degree_type.required' => 'نوع التعليم مطلوب',
            'certificate_url.url' => 'رابط الشهادة غير صحيح',
            'status.required' => 'حالة السجل التعليمي مطلوبة',
            'status.in' => 'حالة السجل التعليمي غير صحيحة',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->currently_studying && $this->end_date) {
                $validator->errors()->add('end_date', 'لا يمكن تحديد تاريخ نهاية إذا كنت تدرس حالياً');
            }
        });
    }
}
