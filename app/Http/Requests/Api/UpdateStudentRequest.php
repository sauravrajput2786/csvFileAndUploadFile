<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $studentId = $this->route('student')?->id;

        return [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:students,email,' . $studentId,
            'course'   => 'required|string|max:255',
            'role'     => 'required|in:admin,user',
            'status'   => 'required|in:active,inactive',

            // ✅ nullable — password optional hai update mein
            'password' => [
                'required',
                'string',
                'min:6',
                'confirmed',
                function (string $attribute, mixed $value, $fail) {
                    // Sirf tab validate karo jab password diya ho
                    if (empty($value)) return;

                    if (str_contains(strtolower($value), 'student')) {
                        $fail("The {$attribute} cannot contain the word 'student'.");
                    }

                    // if (!preg_match('/[A-Z]/', $value)) {
                    //     $fail("The {$attribute} must contain at least one uppercase letter.");
                    // }
                },
            ],
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422)
        );
    }

    public function messages()
    {
        return [
            'password.min'      => 'Password must be at least 6 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
            'email.required'    => 'Email is required.',
            'email.unique'      => 'This email is already taken.',
        ];
    }
}