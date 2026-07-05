<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class LevelRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $required = $this->isMethod('post') ? 'required' : 'nullable';
        return [
            'level.*.name_en' => [$required, 'string', 'max:255'],
            'level.*.name_ar' => [$required, 'string', 'max:255'],
            'level.*.grade_id' => [$required, 'exists:grades,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'level.*.name_en.required' => __('validation.required', ['attribute' => __('level.level_name_en')]),
            'level.*.name_ar.required' => __('validation.required', ['attribute' => __('level.level_name_ar')]),
            'level.*.grade_id.required' => __('validation.required', ['attribute' => __('level.grade_name')]),
            'level.*.grade_id.exists' => __('validation.exists', ['attribute' => __('level.grade_name')]),
        ];
    }
}


