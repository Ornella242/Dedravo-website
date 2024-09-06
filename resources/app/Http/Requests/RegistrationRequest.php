<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegistrationRequest extends FormRequest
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
            'lastname' => 'required',
            'firstname' => 'required',
            'email' => 'required|email|unique:users',
            'phone_code' => 'required',
            'phone_number' => 'required',
            'sex' => 'required',
            "password"=> [
                "required",
                "string",
                "min:8",
                "confirmed",
                "regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[$@$!%*?&]?)[A-Za-z\d$@$!%*?&]{8,}$/", // Au moins une minuscule, une majuscule et un chiffre, 8 caractères minimum
            ],
            // 'terms' => 'accepted',
        ];
    }
}
