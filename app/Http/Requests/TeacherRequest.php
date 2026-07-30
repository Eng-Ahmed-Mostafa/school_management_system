<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TeacherRequest extends FormRequest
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
        $required = $this->isMethod('POST') ? 'required' : 'nullable';

        return [
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'email' => ['required','email',Rule::unique('teachers', 'email')->ignore($this->route('teacher')),],
            'password' => [$required, 'min:8' ,'confirmed'],
            'joining_date' => ['required','date','after_or_equal:today'],
            'address' => ['required', 'string'],
            'specialization_id' => ['required', 'integer','exists:specializations,id'],
            'gender_id' => ['required', 'integer','exists:genders,id']
        ];
    }

    public function messages(): array
    {
        return [
            'name_ar.required' => __('validation.required', ['attribute' => __('teacher.name_ar')]),
            'name_en.required' => __('validation.required', ['attribute' => __('teacher.name_en')]),
            'name_ar.string' => __('validation.string', ['attribute' => __('teacher.name_ar')]),
            'name_en.string' => __('validation.string', ['attribute' => __('teacher.name_en')]),
            'name_ar.max' => __('validation.max.string', ['attribute' => __('teacher.name_ar'), 'max' => 255]),
            'name_en.max' => __('validation.max.string', ['attribute' => __('teacher.name_en'), 'max' => 255]),
            'email.required' => __('validation.required', ['attribute' => __('teacher.email')]),
            'email.email' => __('validation.email', ['attribute' => __('teacher.email')]),
            'email.unique' => __('validation.unique', ['attribute' => __('teacher.email')]),
            'password.required' => __('validation.required', ['attribute' => __('teacher.password')]),
            'password.min' => __('validation.min.string', ['attribute' => __('teacher.password')]),
            'password.confirmed' => __('validation.confirmed', ['attribute' => __('teacher.password')]),
            'joining_date.required' => __('validation.required', ['attribute' => __('teacher.joining_date')]),
            'joining_date.date' => __('validation.date', ['attribute' => __('teacher.joining_date')]),
            'joining_date.after_or_equal' => __('validation.after_or_equal', ['attribute' => __('teacher.joining_date')]),
            'address.required' => __('validation.required', ['attribute' => __('teacher.address')]),
            'address.string' => __('validation.string', ['attribute' => __('teacher.address')]),
            'specialization_id.required' => __('validation.required', ['attribute' => __('teacher.specialization')]),
            'specialization_id.integer' => __('validation.integer', ['attribute' => __('teacher.specialization')]),
            'specialization_id.exists' => __('validation.exists', ['attribute' => __('teacher.specialization')]),
            'gender_id.required' => __('validation.required', ['attribute' => __('teacher.gender')]),
            'gender_id.integer' => __('validation.integer', ['attribute' => __('teacher.gender')]),
            'gender_id.exists' => __('validation.exists', ['attribute' => __('teacher.gender')]),
        ];
    }
}
