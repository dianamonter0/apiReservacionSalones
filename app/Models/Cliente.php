<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    protected $fillable = ['nombre', 'apellido', 'correo', 'telefono', 'direccion'];

    public function reservaciones(): HasMany
    {
        return $this->hasMany(Reservacion::class);
    }
}
