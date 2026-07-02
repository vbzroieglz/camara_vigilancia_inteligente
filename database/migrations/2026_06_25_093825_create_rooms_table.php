<?php
// database/migrations/2024_01_01_000001_create_rooms_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crear tabla de habitaciones de la residencia
     * Cada habitación tiene un número, piso y capacidad
     */
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 10)->unique()->comment('Número de habitación ej: A-101');
            $table->string('piso', 5)->comment('Piso donde está la habitación');
            $table->string('bloque', 10)->nullable()->comment('Bloque o pabellón');
            $table->enum('tipo', ['individual', 'doble', 'triple', 'cuadruple'])
                  ->default('doble')
                  ->comment('Tipo de habitación según capacidad');
            $table->integer('capacidad')->default(2)->comment('Número máximo de estudiantes');
            $table->enum('estado', ['disponible', 'ocupada', 'mantenimiento', 'inactiva'])
                  ->default('disponible');
            $table->text('descripcion')->nullable();
            $table->timestamps();
            $table->softDeletes(); // Para no eliminar físicamente
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};