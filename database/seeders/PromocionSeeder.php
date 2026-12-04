<?php

namespace Database\Seeders;

use App\Models\Promocion;
use Illuminate\Database\Seeder;

class PromocionSeeder extends Seeder
{
    public function run(): void
    {
        Promocion::create(['nombre_promocion' => 'Boda de diciembre', 'descripcion' => '20% en Salón Principal', 'descuento' => 20, 'fecha_inicio' => '2026-12-01', 'fecha_fin' => '2026-12-31']);
        Promocion::create(['nombre_promocion' => 'Graduaciones', 'descripcion' => '15% en cualquier salón', 'descuento' => 15, 'fecha_inicio' => '2027-06-01', 'fecha_fin' => '2027-07-15']);
    }
}
