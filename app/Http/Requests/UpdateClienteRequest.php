<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClienteRequest extends FormRequest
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
            'dni' => 'sometimes|nullable|string|max:255',
            'nombres' => 'sometimes|required|string|max:255',
            'correo' => 'sometimes|nullable|email|max:255',
            'telefono' => 'sometimes|nullable|string|max:255',
            'cargo' => 'sometimes|nullable|string|max:255',
            'origen' => 'sometimes|required|string|max:255',
            'lugar' => 'sometimes|nullable|string|max:255',
            'situacion_obra' => 'sometimes|nullable|string|max:255',
            'horario_llamada' => 'sometimes|nullable|string|max:255',
            'comentarios' => 'sometimes|nullable|string',
        ];
    }
}
