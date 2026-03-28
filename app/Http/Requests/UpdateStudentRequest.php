<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentRequest extends FormRequest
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
        $id = $this->route('student');
        return [
        'first_name'   => 'sometimes|string|max:255',
        'middle_name'  => 'nullable|string|max:255',
        'last_name'    => 'sometimes|string|max:255',
        'email'        => "sometimes|email|unique:students,email,{$id}",
        'phone_number' => 'nullable|string|max:20',
        'date_of_birth'=> 'sometimes|date',
        'gender'       => 'sometimes|in:male,female,other',
        'course'       => 'sometimes|string|max:255',
        'year_level'   => 'sometimes|integer|min:1|max:4',
        'address'      => 'nullable|string',
    ];
    }
}
