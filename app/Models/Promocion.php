<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promocion extends Model
{
    protected $table = 'promociones';

    protected $fillable = ['nombre_promocion', 'descripcion', 'descuento', 'fecha_inicio', 'fecha_fin'];
}
