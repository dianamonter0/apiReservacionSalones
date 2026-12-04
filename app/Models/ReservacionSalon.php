<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReservacionSalon extends Model
{
    protected $table = 'reservacion_salon';

    protected $fillable = ['reservacion_id', 'salon_id', 'precio', 'cantidad_horas'];

    public function reservacion(): BelongsTo
    {
        return $this->belongsTo(Reservacion::class);
    }

    public function salon(): BelongsTo
    {
        return $this->belongsTo(Salon::class);
    }
}
