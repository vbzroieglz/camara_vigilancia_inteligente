<?php
// database/migrations/2024_01_01_000008_create_access_logs_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabla de registros de acceso (entradas y salidas)
     * Es la tabla central del sistema de control de acceso
     * Se genera a partir de detection_events procesados
     */
    public function up(): void
    {
        Schema::create('access_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                  ->constrained('students')
                  ->onDelete('cascade')
                  ->comment('Estudiante que entró o salió');

            $table->foreignId('camera_id')
                  ->nullable()
                  ->constrained('cameras')
                  ->onDelete('set null')
                  ->comment('Cámara que registró el acceso');

            $table->foreignId('detection_event_id')
                  ->nullable()
                  ->constrained('detection_events')
                  ->onDelete('set null')
                  ->comment('Evento de detección que generó este registro');

            // Tipo de evento
            $table->enum('tipo_evento', [
                'entrada',       // Llegó a la residencia
                'salida'         // Salió de la residencia
            ]);

            // Método de registro
            $table->enum('metodo_registro', [
                'automatico_facial',    // Reconocimiento facial automático
                'automatico_marcha',    // Reconocimiento de marcha automático
                'automatico_mixto',     // Ambos métodos
                'manual',               // Registrado manualmente por encargado
                'qr'                    // Escaneo de código QR
            ])->default('automatico_facial');

            // Timestamps del evento
            $table->timestamp('timestamp_evento')
                  ->comment('Momento exacto de la entrada o salida');

            // ¿Estaba dentro del horario permitido?
            $table->boolean('dentro_horario')->default(true)
                  ->comment('Si el acceso ocurrió en horario permitido');
            $table->boolean('alerta_generada')->default(false)
                  ->comment('Si este acceso generó una alerta');

            // Foto del momento del acceso
            $table->string('foto_acceso')->nullable()
                  ->comment('Foto capturada en el momento del acceso');

            $table->decimal('confianza_identificacion', 5, 4)->nullable()
                  ->comment('Nivel de confianza de la identificación');

            // Quién registró (para registros manuales)
            $table->foreignId('registrado_por')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null')
                  ->comment('Usuario que hizo el registro manual');

            $table->text('observaciones')->nullable();

            $table->timestamps();

            // Índices para reportes y dashboard
            $table->index('timestamp_evento');
            $table->index(['student_id', 'timestamp_evento']);
            $table->index(['tipo_evento', 'timestamp_evento']);
            $table->index('dentro_horario');
            $table->index('alerta_generada');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('access_logs');
    }
};