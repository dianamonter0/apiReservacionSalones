<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Reservacion;
use App\Models\Salon;
use Illuminate\Database\Seeder;

class ReservacionSeeder extends Seeder
{
    public function run(): void
    {
        $ana = Cliente::where('correo', 'ana@mail.com')->first();
        $luis = Cliente::where('correo', 'luis@mail.com')->first();
        $principal = Salon::where('nombre_salon', 'Salón Principal')->first();
        $terraza = Salon::where('nombre_salon', 'Terraza')->first();

        $r1 = Reservacion::create([
            'cliente_id' => $ana->id,
            'fecha_reservacion' => '2026-11-10',
            'fecha_evento' => '2026-12-12',
            'hora_inicio' => '18:00',
            'hora_fin' => '23:00',
            'estado' => 'confirmada',
            'observaciones' => 'Boda',
        ]);
        $r1->salones()->attach($principal->id, ['precio' => 5000, 'cantidad_horas' => 5]);

        $r2 = Reservacion::create([
            'cliente_id' => $luis->id,
            'fecha_reservacion' => '2026-11-20',
            'fecha_evento' => '2026-12-19',
            'hora_inicio' => '19:00',
            'hora_fin' => '22:00',
            'estado' => 'pendiente',
            'observaciones' => 'Cumpleaños',
        ]);
        $r2->salones()->attach($terraza->id, ['precio' => 3500, 'cantidad_horas' => 3]);
    }
}
