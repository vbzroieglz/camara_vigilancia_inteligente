<?php
// app/Presentation/Requests/LoginRequest.php

namespace App\Presentation\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validación del formulario de login
 */
class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Cualquiera puede intentar hacer login
    }

    public function rules(): array
    {
        return [
            'email'    => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required'    => 'El correo electrónico es obligatorio.',
            'email.email'       => 'Ingresa un correo electrónico válido.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min'      => 'La contraseña debe tener al menos 8 caracteres.',
        ];
    }
}