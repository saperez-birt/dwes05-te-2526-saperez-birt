<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGeneroRequest extends FormRequest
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
            'nombre' => 'required|string|max:50',
            'descripcion' => 'nullable|string',
            'icono' => 'nullable|string|max:255'
        ];
    }

    public function messages()
    {
        return [
            'nombre.required' => 'El nombre del género es obligatorio.',
            'nombre.string' => 'El nombre del género debe ser una cadena de texto.',
            'nombre.max' => 'El nombre del género no puede tener más de 50 caracteres.',
            'descripcion.string' => 'La descripción del género debe ser una cadena de texto.',
            'icono.string' => 'El icono del género debe ser una cadena de texto.',
            'icono.max' => 'El icono del género no puede tener más de 255 caracteres.'
        ];
    }
}
