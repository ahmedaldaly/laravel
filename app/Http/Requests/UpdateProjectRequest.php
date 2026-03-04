<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProjectRequest extends FormRequest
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
            'is_published' => $this->has('is_published') ? 1 : 0,
            'is_featured' => $this->has('is_featured') ? 1 : 0,
        ]);

        if ($this->has('technologies') && is_string($this->technologies)) {
            $this->merge([
                'technologies' => array_map('trim', array_filter(explode(',', $this->technologies))),
            ]);
        }

        if ($this->has('features') && is_string($this->features)) {
            $this->merge([
                'features' => array_map('trim', array_filter(explode("\n", $this->features))),
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|array',
            'title.ar' => 'required|string|max:255',
            'title.en' => 'required|string|max:255',
            'short_description' => 'required|array',
            'short_description.ar' => 'required|string|max:500',
            'short_description.en' => 'required|string|max:500',
            'description' => 'required|array',
            'description.ar' => 'required|string|min:10',
            'description.en' => 'required|string|min:10',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'gallery' => 'nullable|array',
            'gallery.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'technologies' => 'nullable|array',
            'technologies.*' => 'string|max:100',
            'category' => 'required|string|max:100',
            'client' => 'nullable|string|max:255',
            'project_url' => 'nullable|url|max:255',
            'github_url' => 'nullable|url|max:255',
            'demo_url' => 'nullable|url|max:255',
            'start_date' => 'nullable|date|before_or_equal:today',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:planning,in_progress,completed,on_hold',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'features' => 'nullable|array',
            'features.*' => 'string|max:255',
            'position' => 'nullable|integer|min:1',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'عنوان المشروع مطلوب',
            'title.ar.required' => 'عنوان المشروع بالعربية مطلوب',
            'title.en.required' => 'عنوان المشروع بالإنجليزية مطلوب',
            'short_description.required' => 'الوصف المختصر مطلوب',
            'short_description.ar.required' => 'الوصف المختصر بالعربية مطلوب',
            'short_description.en.required' => 'الوصف المختصر بالإنجليزية مطلوب',
            'description.required' => 'وصف المشروع مطلوب',
            'description.ar.required' => 'وصف المشروع بالعربية مطلوب',
            'description.en.required' => 'وصف المشروع بالإنجليزية مطلوب',
            'image.image' => 'يجب أن يكون الملف صورة',
            'image.mimes' => 'يجب أن تكون الصورة من نوع: jpeg, png, jpg, gif, webp',
            'image.max' => 'حجم الصورة يجب ألا يتجاوز 2 ميجابايت',
            'gallery.array' => 'صور المعرض يجب أن تكون مصفوفة',
            'gallery.*.image' => 'ملفات المعرض يجب أن تكون صوراً',
            'gallery.*.mimes' => 'صور المعرض يجب أن تكون من نوع: jpeg, png, jpg, gif, webp',
            'gallery.*.max' => 'حجم صورة المعرض يجب ألا يتجاوز 2 ميجابايت',
            'category.required' => 'فئة المشروع مطلوبة',
            'project_url.url' => 'رابط المشروع غير صحيح',
            'github_url.url' => 'رابط GitHub غير صحيح',
            'demo_url.url' => 'رابط العرض التوضيحي غير صحيح',
            'start_date.before_or_equal' => 'تاريخ البداية يجب أن يكون اليوم أو قبله',
            'end_date.after_or_equal' => 'تاريخ النهاية يجب أن يكون بعد تاريخ البداية',
            'status.required' => 'حالة المشروع مطلوبة',
            'status.in' => 'حالة المشروع غير صحيحة',
        ];
    }
}
