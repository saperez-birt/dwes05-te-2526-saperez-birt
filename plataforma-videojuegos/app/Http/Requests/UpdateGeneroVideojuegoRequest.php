<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGeneroVideojuegoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'es_principal' => 'sometimes|boolean',
            'orden'        => 'sometimes|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'es_principal.boolean' => 'El campo es_principal debe ser true o false.',
            'orden.integer'        => 'El orden debe ser un número entero.',
            'orden.min'            => 'El orden no puede ser negativo.',
        ];
    }
}
