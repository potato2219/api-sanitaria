<?php

namespace App\Http\Requests\Medico;

use App\Http\Requests\ApiFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class StoreMedicalHistoryRequest extends ApiFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'fecha' => ['required', 'date', 'before_or_equal:today'],
            'diagnostico' => ['required', 'string', 'max:255'],
            'tratamiento' => ['required', 'string', 'max:2000'],
            'observaciones' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }
}
