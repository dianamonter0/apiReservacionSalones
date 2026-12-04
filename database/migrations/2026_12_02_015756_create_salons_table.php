<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salones', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_salon', 100);
            $table->integer('capacidad');
            $table->string('ubicacion', 150);
            $table->decimal('precio_base', 10, 2)->default(0);
            $table->string('estado', 30)->default('disponible');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salones');
    }
};
