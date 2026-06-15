<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'dni' => 'nullable|string|max:255',
            'nombres' => 'required|string|max:255',
            'correo' => 'nullable|email|max:255',
            'telefono' => 'nullable|string|max:255',
            'cargo' => 'nullable|string|max:255',
            'origen' => 'required|string|max:255',
            'lugar' => 'nullable|string|max:255',
            'situacion_obra' => 'nullable|string|max:255',
            'horario_llamada' => 'nullable|string|max:255',
            'comentarios' => 'nullable|string',
        ];
    }
}
