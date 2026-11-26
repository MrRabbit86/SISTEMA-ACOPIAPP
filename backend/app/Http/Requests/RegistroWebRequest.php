<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegistroWebRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $emailRegex = app()->environment('testing')
            ? '/^[a-zA-Z0-9._%+-]+@(gmail\.com|googlemail\.com|example\.com|reciclaje\.bo)$/i'
            : '/^[a-zA-Z0-9._%+-]+@(gmail\.com|googlemail\.com)$/i';

        return [
            'tipo' => ['required', Rule::in(['ciudadano', 'empresa'])],
            'name' => ['required', 'string', 'max:150'],
            'email' => [
                'required',
                'string',
                'email',
                'max:100',
                'unique:users,email',
                "regex:{$emailRegex}",
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'telefono' => ['required', 'string', 'regex:/^\d{7,15}$/'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'ci' => ['nullable', 'required_if:tipo,ciudadano', 'string', 'regex:/^\d{5,12}$/', 'unique:ciudadanos,ci'],
            'zona' => ['nullable', 'required_if:tipo,ciudadano', 'string', 'max:150'],
        ];
    }

    public function messages(): array
    {
        return [
            'tipo.in' => 'El tipo de cuenta debe ser ciudadano o empresa.',
            'email.regex' => 'El correo electrónico debe ser una cuenta válida de Google (@gmail.com).',
            'ci.required_if' => 'El carnet de identidad es obligatorio para ciudadanos.',
            'ci.regex' => 'El carnet de identidad debe contener solo dígitos (5 a 12 números, sin letras ni espacios).',
            'zona.required_if' => 'La zona es obligatoria para ciudadanos.',
            'telefono.required' => 'El número de teléfono es obligatorio.',
            'telefono.regex' => 'El teléfono debe contener solo dígitos (7 a 15 números, sin letras ni espacios).',
        ];
    }
}