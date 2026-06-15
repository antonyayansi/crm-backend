<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Cliente extends Model
{
    protected $fillable = [
        'dni',
        'nombres',
        'correo',
        'telefono',
        'cargo',
        'origen',
        'lugar',
        'situacion_obra',
        'horario_llamada',
        'comentarios',
    ];

    public function empresas(): BelongsToMany
    {
        return $this->belongsToMany(Empresa::class, 'empresaclientes', 'clientes_id', 'empresas_id')
            ->withPivot(['fecha_inicio', 'cargo'])
            ->withTimestamps();
    }
}
