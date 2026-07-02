<?php
// database/migrations/2024_01_01_000009_create_schedules_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabla de horarios permitidos de salida
     * Define hasta qué hora puede salir cada categoría de estudiante
     */
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100)->comment('Nombre del horario ej: Horario Normal Semana');
            $table->text('descripcion')->nullable();

            // A qué categoría aplica
            $table->enum('categoria', ['normal', 'especial', 'sin_restriccion'])
                  ->default('normal');

            // Días de la semana (1=Lunes ... 7=Domingo)
            $table->json('dias_semana')
                  ->comment('Array de días ej: [1,2,3,4,5] para lunes a viernes');

            // Horario permitido
            $table->time('hora_salida_max')
                  ->comment('Hora máxima de salida ej: 22:00:00');
            $table->time('hora_retorno_max')
                  ->comment('Hora máxima de retorno ej: 23:00:00');
            $table->time('hora_salida_min')->default('06:00:00')
                  ->comment('Hora mínima de salida (apertura) ej: 06:00:00');

            $table->boolean('activo')->default(true);

            // Creado por un administrador
            $table->foreignId('creado_por')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');

            $table->timestamps();
        });

        // Tabla de permisos especiales individuales por estudiante
        Schema::create('student_special_permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->string('motivo', 200)->comment('Razón del permiso especial');
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->time('hora_retorno_max')->nullable()->comment('Hora límite específica para este permiso');
            $table->enum('estado', ['activo', 'usado', 'vencido', 'cancelado'])->default('activo');
            $table->foreignId('autorizado_por')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_special_permissions');
        Schema::dropIfExists('schedules');
    }
};