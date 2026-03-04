<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSkillRequest extends FormRequest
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
            'featured' => $this->has('featured') ? 1 : 0,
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
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('skills', 'name')->ignore($this->skill->id)
            ],
            'name_ar' => 'nullable|string|max:255',
            'category' => 'required|string|max:100',
            'proficiency_level' => 'required|integer|min:1|max:100',
            'proficiency_label' => 'required|string|max:50',
            'icon' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
            'years_of_experience' => 'nullable|integer|min:0|max:50',
            'featured' => 'boolean',
            'position' => 'nullable|integer|min:1',
            'status' => 'required|in:active,inactive',
            'certification_url' => 'nullable|url|max:255',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'اسم المهارة مطلوب',
            'name.unique' => 'اسم المهارة موجود مسبقاً',
            'name.max' => 'اسم المهارة يجب ألا يتجاوز 255 حرف',
            'category.required' => 'فئة المهارة مطلوبة',
            'proficiency_level.required' => 'مستوى الإتقان مطلوب',
            'proficiency_level.min' => 'مستوى الإتقان يجب أن يكون على الأقل 1',
            'proficiency_level.max' => 'مستوى الإتقان يجب ألا يتجاوز 100',
            'proficiency_label.required' => 'تسمية مستوى الإتقان مطلوبة',
            'color.regex' => 'لون المهارة يجب أن يكون بصيغة hex صحيحة (مثل: #FF0000)',
            'years_of_experience.min' => 'سنوات الخبرة يجب أن تكون 0 أو أكثر',
            'years_of_experience.max' => 'سنوات الخبرة يجب ألا تتجاوز 50 سنة',
            'status.required' => 'حالة المهارة مطلوبة',
            'status.in' => 'حالة المهارة غير صحيحة',
            'certification_url.url' => 'رابط الشهادة غير صحيح',
        ];
    }
}
