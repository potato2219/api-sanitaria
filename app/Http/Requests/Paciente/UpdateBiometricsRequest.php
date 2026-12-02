<?php

namespace App\Http\Requests\Paciente;

use App\Http\Requests\ApiFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class UpdateBiometricsRequest extends ApiFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'peso' => ['required_without:altura', 'numeric', 'min:1', 'max:500'],
            'altura' => ['required_without:peso', 'numeric', 'min:30', 'max:300'],
        ];
    }
}
