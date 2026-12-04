<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Reservacion extends Model
{
    protected $table = 'reservaciones';

    protected $fillable = [
        'cliente_id',
        'fecha_reservacion',
        'fecha_evento',
        'hora_inicio',
        'hora_fin',
        'estado',
        'observaciones',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function salones(): BelongsToMany
    {
        return $this->belongsToMany(Salon::class, 'reservacion_salon', 'reservacion_id', 'salon_id')
            ->withPivot('precio', 'cantidad_horas')
            ->withTimestamps();
    }
}
