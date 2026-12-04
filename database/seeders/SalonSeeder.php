<?php

namespace Database\Seeders;

use App\Models\Salon;
use Illuminate\Database\Seeder;

class SalonSeeder extends Seeder
{
    public function run(): void
    {
        Salon::create(['nombre_salon' => 'Salón Principal', 'capacidad' => 200, 'ubicacion' => 'Edificio A', 'precio_base' => 5000, 'estado' => 'disponible']);
        Salon::create(['nombre_salon' => 'Salón Ejecutivo', 'capacidad' => 50, 'ubicacion' => 'Edificio B', 'precio_base' => 2500, 'estado' => 'disponible']);
        Salon::create(['nombre_salon' => 'Terraza', 'capacidad' => 100, 'ubicacion' => 'Exterior', 'precio_base' => 3500, 'estado' => 'disponible']);
    }
}
