<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Salon extends Model
{
    protected $table = 'salones';

    protected $fillable = ['nombre_salon', 'capacidad', 'ubicacion', 'precio_base', 'estado'];

    public function reservaciones(): BelongsToMany
    {
        return $this->belongsToMany(Reservacion::class, 'reservacion_salon', 'salon_id', 'reservacion_id')
            ->withPivot('precio', 'cantidad_horas')
            ->withTimestamps();
    }
}
