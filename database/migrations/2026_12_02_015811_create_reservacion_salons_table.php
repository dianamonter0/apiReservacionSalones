<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservacion_salon', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservacion_id')->constrained('reservaciones')->onDelete('cascade');
            $table->foreignId('salon_id')->constrained('salones')->onDelete('restrict');
            $table->decimal('precio', 10, 2);
            $table->integer('cantidad_horas')->default(1);
            $table->timestamps();
            $table->unique(['reservacion_id', 'salon_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservacion_salon');
    }
};
