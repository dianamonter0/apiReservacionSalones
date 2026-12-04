<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Promocion;
use App\Models\Reservacion;
use App\Models\Salon;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (!Cliente::exists()) {
            $this->call(ClienteSeeder::class);
        }

        if (!Salon::exists()) {
            $this->call(SalonSeeder::class);
        }

        if (!Promocion::exists()) {
            $this->call(PromocionSeeder::class);
        }

        if (!Reservacion::exists()) {
            $this->call(ReservacionSeeder::class);
        }
    }
}
