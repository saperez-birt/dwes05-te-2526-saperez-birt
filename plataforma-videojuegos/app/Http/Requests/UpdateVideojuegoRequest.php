<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVideojuegoRequest extends FormRequest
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
            'titulo'      => 'sometimes|string|max:100',
            'descripcion' => 'nullable|string',
            'estudio'     => 'nullable|string|max:100',
            'editora'     => 'nullable|string|max:100',
        ];
    }

    public function messages()
    {
        return [
            'titulo.string'   	 => 'El título debe ser una cadena de texto.',
            'titulo.max'      	 => 'El título no puede tener más de 100 caracteres.',
            'descripcion.string' => 'La descripción debe ser una cadena de texto.',
            'estudio.string'     => 'El estudio debe ser una cadena de texto.',
            'estudio.max'        => 'El estudio no puede tener más de 100 caracteres.',
            'editora.string'     => 'La editora debe ser una cadena de texto.',
            'editora.max'        => 'La editora no puede tener más de 100 caracteres.',
        ];
    }
}
