<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RunClassificationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->isTeacher() || $this->user()->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'student_id' => ['required', 'exists:students,id'],
            'decomposition' => ['required', 'numeric', 'min:0', 'max:100'],
            'pattern_recognition' => ['required', 'numeric', 'min:0', 'max:100'],
            'abstraction' => ['required', 'numeric', 'min:0', 'max:100'],
            'algorithmic_thinking' => ['required', 'numeric', 'min:0', 'max:100'],
        ];
    }
}
