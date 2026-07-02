<?php
// database/migrations/2024_01_01_000011_create_visitor_logs_and_audit_logs_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabla de visitantes externos
        Schema::create('visitor_logs', function (Blueprint $table) {
            $table->id();

            $table->string('nombre_visitante', 100);
            $table->string('dni_visitante', 8)->nullable();
            $table->string('telefono_visitante', 15)->nullable();
            $table->string('motivo_visita', 200);

            // Estudiante que recibe la visita
            $table->foreignId('student_id')
                  ->constrained('students')
                  ->onDelete('cascade')
                  ->comment('Estudiante residente que recibe la visita');

            $table->timestamp('hora_entrada');
            $table->timestamp('hora_salida')->nullable();
            $table->string('foto_visitante')->nullable();

            // Quién autorizó la visita
            $table->foreignId('autorizado_por')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');

            $table->enum('estado', ['activa', 'finalizada', 'no_autorizada'])
                  ->default('activa');

            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->index('hora_entrada');
            $table->index('student_id');
        });

        // Tabla de auditoría del sistema
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null')
                  ->comment('Usuario que realizó la acción');

            $table->string('accion', 100)
                  ->comment('Acción realizada ej: estudiante.crear, camara.desactivar');
            $table->string('modulo', 50)
                  ->comment('Módulo del sistema ej: estudiantes, camaras');

            // Qué entidad fue afectada
            $table->string('entidad_tipo', 50)->nullable()
                  ->comment('Nombre del modelo ej: Student, Camera');
            $table->unsignedBigInteger('entidad_id')->nullable()
                  ->comment('ID del registro afectado');

            // Datos del cambio
            $table->json('valores_anteriores')->nullable()
                  ->comment('Estado anterior del registro');
            $table->json('valores_nuevos')->nullable()
                  ->comment('Estado nuevo del registro');

            // Información de la request
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->string('url', 500)->nullable();
            $table->string('metodo_http', 10)->nullable();

            $table->enum('resultado', ['exitoso', 'fallido'])->default('exitoso');
            $table->text('descripcion')->nullable();

            $table->timestamp('created_at')->useCurrent();

            // Índices para búsquedas en auditoría
            $table->index('user_id');
            $table->index('accion');
            $table->index('modulo');
            $table->index('created_at');
            $table->index(['entidad_tipo', 'entidad_id']);
        });

        // Tabla de reportes generados
        Schema::create('reports', function (Blueprint $table) {
            $table->id();

            $table->string('nombre', 200)->comment('Nombre del reporte');
            $table->enum('tipo', [
                'diario_accesos',
                'semanal_patrones',
                'mensual_actividad',
                'fuera_horario',
                'ausencias',
                'frecuencia_salidas',
                'personalizado'
            ]);

            $table->json('parametros')
                  ->comment('Parámetros con los que se generó el reporte');

            $table->string('archivo_path')->nullable()
                  ->comment('Ruta del archivo PDF/Excel generado');
            $table->enum('formato', ['pdf', 'excel', 'csv'])->default('pdf');

            $table->enum('estado', ['generando', 'listo', 'error'])->default('generando');

            $table->foreignId('generado_por')
                  ->constrained('users')
                  ->onDelete('cascade');

            $table->timestamp('periodo_inicio')->nullable();
            $table->timestamp('periodo_fin')->nullable();
            $table->timestamp('generado_en')->nullable();

            $table->integer('total_registros')->default(0);
            $table->text('notas')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('visitor_logs');
    }
};