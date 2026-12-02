<?php

namespace App\Http\Requests\Auth;

use App\Enums\UserRole;
use App\Http\Requests\ApiFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class RegisterRequest extends ApiFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:6'],
            'rol' => ['sometimes', 'nullable', Rule::enum(UserRole::class)],
            'dni' => ['sometimes', 'nullable', 'string', 'max:20', Rule::unique('users', 'dni')],
            'fecha_nacimiento' => ['sometimes', 'nullable', 'date', 'before_or_equal:today'],
            'telefono' => ['sometimes', 'nullable', 'string', 'max:30'],
            'peso' => ['sometimes', 'nullable', 'numeric', 'min:1', 'max:500'],
            'altura' => ['sometimes', 'nullable', 'numeric', 'min:30', 'max:300'],
            'alergias' => ['sometimes', 'nullable', 'string', 'max:1000'],
        ];
    }
}
