<?php
// database/migrations/2024_01_01_000004_create_students_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabla de estudiantes residentes
     * Contiene toda la información académica y de residencia
     */
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();

            // Relación con usuario del sistema
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade')
                  ->comment('Usuario del sistema asociado');

            // Relación con habitación
            $table->foreignId('room_id')
                  ->nullable()
                  ->constrained('rooms')
                  ->onDelete('set null')
                  ->comment('Habitación asignada');

            // Datos académicos
            $table->string('codigo_estudiante', 20)->unique()
                  ->comment('Código universitario ej: 2021100001');
            $table->string('carrera', 100)->comment('Nombre de la carrera universitaria');
            $table->string('facultad', 100)->nullable()->comment('Facultad o escuela');
            $table->integer('ciclo')->default(1)->comment('Ciclo académico actual 1-10');
            $table->year('anno_ingreso')->comment('Año de ingreso a la universidad');

            // Datos personales adicionales
            $table->date('fecha_nacimiento')->nullable();
            $table->enum('genero', ['masculino', 'femenino'])->comment('Género del estudiante');
            $table->string('ciudad_origen', 100)->nullable()->comment('Ciudad de donde proviene');
            $table->string('departamento_origen', 100)->nullable();

            // Contacto de emergencia
            $table->string('contacto_emergencia_nombre', 100)->nullable();
            $table->string('contacto_emergencia_telefono', 15)->nullable();
            $table->string('contacto_emergencia_relacion', 50)->nullable()
                  ->comment('Relación: padre, madre, hermano, etc.');

            // Estado en la residencia
            $table->enum('estado_residencia', [
                'activo',        // Reside actualmente
                'inactivo',      // No reside temporalmente
                'de_permiso',    // Tiene permiso de salida especial
                'suspendido',    // Suspendido de la residencia
                'egresado'       // Ya no es residente
            ])->default('activo');

            $table->date('fecha_ingreso_residencia')->comment('Cuándo empezó a residir');
            $table->date('fecha_salida_residencia')->nullable()->comment('Cuándo dejó la residencia');

            // QR único para identificación alternativa
            $table->string('codigo_qr', 100)->unique()->nullable()
                  ->comment('Código único para QR de identificación');

            // Configuración de horarios
            $table->enum('categoria_horario', ['normal', 'especial', 'sin_restriccion'])
                  ->default('normal')
                  ->comment('Categoría que determina qué horario aplica');

            $table->text('observaciones')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Índices
            $table->index('codigo_estudiante');
            $table->index('estado_residencia');
            $table->index('carrera');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};