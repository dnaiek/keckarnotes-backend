<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Seguridad básica: Verificar si la nota pertenece al usuario que intenta editarla
        $note = $this->route('note');
        return $note && $note->user_id === auth()->id();
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|min:3|max:255',
            'content' => 'required|string|max:10000',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'El título actualizado es obligatorio.',
            'title.min' => 'El título actualizado debe tener al menos 3 caracteres.',
            'content.required' => 'El contenido actualizado no puede estar vacío.',
        ];
    }
}