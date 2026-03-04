<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => 'required|in:new,in_progress,resolved,closed',
            'priority' => 'required|in:low,medium,high,urgent',
            'admin_notes' => 'nullable|string|max:2000',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'status.required' => 'حالة الرسالة مطلوبة',
            'status.in' => 'حالة الرسالة غير صحيحة',
            'priority.required' => 'أولوية الرسالة مطلوبة',
            'priority.in' => 'أولوية الرسالة غير صحيحة',
            'admin_notes.max' => 'ملاحظات الإدارة يجب ألا تتجاوز 2000 حرف',
        ];
    }
}