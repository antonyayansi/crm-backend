<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClienteResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'dni' => $this->dni,
            'nombres' => $this->nombres,
            'correo' => $this->correo,
            'telefono' => $this->telefono,
            'cargo' => $this->cargo,
            'origen' => $this->origen,
            'lugar' => $this->lugar,
            'situacion_obra' => $this->situacion_obra,
            'horario_llamada' => $this->horario_llamada,
            'comentarios' => $this->comentarios,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
