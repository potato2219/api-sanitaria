<?php

namespace App\Http\Requests\Medico;

use App\Http\Requests\ApiFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class UpdateAllergiesRequest extends ApiFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'alergias' => ['present', 'nullable', 'string', 'max:1000'],
        ];
    }
}
