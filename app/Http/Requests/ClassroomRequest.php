<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ClassroomRequest extends FormRequest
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
            'name_ar' => [$required, 'string', 'max:255'],
            'name_en' => [$required, 'string', 'max:255'],
            'grade_id' => [$required, 'exists:grades,id'],
            'level_id' => [$required, 'exists:levels,id'],
            'status' => [$required, 'in:active,inactive'],
        ];
    }

    public function messages(): array
    {
        return [
            'classroom_name.required' => __('validation.required', ['attribute' => __('classroom.classroom_name')]),
            'classroom_name.string' => __('validation.string', ['attribute' => __('classroom.classroom_name')]),
            'classroom_name.max' => __('validation.max.string', ['attribute' => __('classroom.classroom_name'), 'max' => 255]),
            'grade_id.required' => __('validation.required', ['attribute' => __('classroom.grade_name')]),
            'grade_id.exists' => __('validation.exists', ['attribute' => __('classroom.grade_name')]),
            'level_id.required' => __('validation.required', ['attribute' => __('classroom.level_name')]),
            'level_id.exists' => __('validation.exists', ['attribute' => __('classroom.level_name')]),
            'status.required' => __('validation.required', ['attribute' => __('classroom.status')]),
            'status.in' => __('validation.in', ['attribute' => __('classroom.status')]),
        ];
    }
}
