<?php

namespace Database\Seeders;

use App\Models\Cliente;
use Illuminate\Database\Seeder;

class ClienteSeeder extends Seeder
{
    public function run(): void
    {
        Cliente::create(['nombre' => 'Ana', 'apellido' => 'López', 'correo' => 'ana@mail.com', 'telefono' => '9711234567', 'direccion' => 'Salina Cruz']);
        Cliente::create(['nombre' => 'Luis', 'apellido' => 'Pérez', 'correo' => 'luis@mail.com', 'telefono' => '9717654321', 'direccion' => 'Juchitán']);
        Cliente::create(['nombre' => 'María', 'apellido' => 'García', 'correo' => 'maria@mail.com', 'telefono' => '9715555555', 'direccion' => 'Tehuantepec']);
    }
}
