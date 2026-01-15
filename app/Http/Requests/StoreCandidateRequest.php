<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCandidateRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:candidates,email'],
            'phone' => ['required', 'string', 'max:255', 'unique:candidates,phone'],
            'student_number' => ['required', 'string', 'max:255', 'unique:candidates,student_number'],
            'major' => ['required', 'string', 'max:255'],
            'receipt_path' => ['nullable', 'string', 'max:255'],
            'course_id' => ['required', 'exists:courses,id'],
        ];
    }
}
