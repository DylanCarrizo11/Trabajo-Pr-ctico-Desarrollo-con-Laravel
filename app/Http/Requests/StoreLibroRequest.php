<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLibroRequest extends FormRequest
{
    /**
     * Autorizar el request.
     */
    public function authorize()
    {
        return true; // Cambiar si en algún momento usás Auth
    }

    /**
     * Reglas de validación.
     */
    public function rules()
    {
        $currentYear = date('Y');

        return [
            'titulo'    => 'required|string|max:255',
            'autor'     => 'required|string|max:255',
            'anio'      => "required|integer|min:1900|max:{$currentYear}",
            'editorial' => 'nullable|string|max:255',
        ];
    }

    /**
     * Mensajes personalizados para errores de validación.
     */
    public function messages()
    {
        return [
            'titulo.required' => 'El título es obligatorio.',
            'autor.required'  => 'El autor es obligatorio.',
            'anio.required'   => 'El año de publicación es obligatorio.',
            'anio.integer'    => 'El año debe ser un número entero.',
            'anio.min'        => 'El año no puede ser anterior a 1900.',
            'anio.max'        => 'El año no puede ser mayor al actual.',
            'editorial.max'   => 'La editorial no puede superar los 255 caracteres.',
        ];
    }
}
