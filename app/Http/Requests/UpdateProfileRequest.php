<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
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
            'is_active' => $this->has('is_active') ? 1 : 0,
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
            'first_name' => 'required|array',
            'first_name.en' => 'required|string|max:100',
            'first_name.ar' => 'nullable|string|max:100',

            'last_name' => 'required|array',
            'last_name.en' => 'required|string|max:100',
            'last_name.ar' => 'nullable|string|max:100',

            'title' => 'required|array',
            'title.en' => 'required|string|max:255',
            'title.ar' => 'nullable|string|max:255',

            'bio' => 'nullable|array',
            'bio.en' => 'nullable|string|max:2000',
            'bio.ar' => 'nullable|string|max:2000',

            'location' => 'nullable|array',
            'location.en' => 'nullable|string|max:255',
            'location.ar' => 'nullable|string|max:255',

            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'favicon' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,ico|max:1024',
            'cv' => 'nullable|file|mimes:pdf,doc,docx|max:5120',

            'website' => 'nullable|url|max:255',
            'github' => 'nullable|url|max:255',
            'linkedin' => 'nullable|url|max:255',
            'facebook' => 'nullable|url|max:255',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date|before:today',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'first_name.required' => 'الاسم الأول مطلوب',
            'first_name.max' => 'الاسم الأول يجب ألا يتجاوز 100 حرف',
            'last_name.required' => 'الاسم الأخير مطلوب',
            'last_name.max' => 'الاسم الأخير يجب ألا يتجاوز 100 حرف',
            'title.required' => 'المسمى الوظيفي مطلوب',
            'title.max' => 'المسمى الوظيفي يجب ألا يتجاوز 255 حرف',
            'bio.max' => 'النبذة الشخصية يجب ألا تتجاوز 2000 حرف',
            'avatar.image' => 'يجب أن يكون الملف صورة',
            'avatar.mimes' => 'يجب أن تكون الصورة من نوع: jpeg, png, jpg, gif, webp',
            'avatar.max' => 'حجم الصورة يجب ألا يتجاوز 2 ميجابايت',
            'favicon.image' => 'يجب أن يكون ملف الأيقونة صورة',
            'favicon.mimes' => 'يجب أن تكون الأيقونة من نوع: jpeg, png, jpg, gif, webp, ico',
            'favicon.max' => 'حجم ملف الأيقونة يجب ألا يتجاوز 1 ميجابايت',
            'cv.file' => 'يجب أن يكون الملف ملفاً',
            'cv.mimes' => 'يجب أن يكون ملف السيرة الذاتية من نوع: pdf, doc, docx',
            'cv.max' => 'حجم ملف السيرة الذاتية يجب ألا يتجاوز 5 ميجابايت',
            'location.max' => 'الموقع يجب ألا يتجاوز 255 حرف',
            'website.url' => 'رابط الموقع الشخصي غير صحيح',
            'github.url' => 'رابط GitHub غير صحيح',
            'linkedin.url' => 'رابط LinkedIn غير صحيح',
            'facebook.url' => 'رابط Facebook غير صحيح',
            'phone.max' => 'رقم الهاتف يجب ألا يتجاوز 20 حرف',
            'date_of_birth.date' => 'تاريخ الميلاد غير صحيح',
            'date_of_birth.before' => 'تاريخ الميلاد يجب أن يكون قبل اليوم',
        ];
    }
}
