<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreNoteRequest extends FormRequest
{
    // OBLIGATORIO: Cambiar a true para permitir que usuarios autenticados usen este validador
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|min:3|max:255',
            'content' => 'required|string|max:10000',
        ];
    }

    // VALOR RECLUTADOR: Personalizar mensajes de error limpios para la API
    public function messages(): array
    {
        return [
            'title.required' => 'El título de la nota es obligatorio.',
            'title.min' => 'El título debe tener al menos 3 caracteres.',
            'title.max' => 'El título no puede exceder los 255 caracteres.',
            'content.required' => 'El contenido de la nota no puede estar vacío.',
            'content.max' => 'La nota es demasiado larga (máximo 10,000 caracteres).',
        ];
    }
}