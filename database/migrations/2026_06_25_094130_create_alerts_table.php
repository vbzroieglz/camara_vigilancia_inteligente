<?php
// database/migrations/2024_01_01_000010_create_alerts_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabla de alertas del sistema
     * Se generan automáticamente o manualmente
     */
    public function up(): void
    {
        Schema::create('alerts', function (Blueprint $table) {
            $table->id();

            // Tipo de alerta
            $table->enum('tipo', [
                'salida_fuera_horario',      // Salió después de la hora límite
                'persona_no_reconocida',     // Alguien no identificado en zona
                'ausencia_prolongada',        // No ha regresado en X horas
                'acceso_no_autorizado',      // Intento de acceso denegado
                'camara_desconectada',       // Una cámara dejó de responder
                'sistema_error',             // Error en el sistema
                'manual'                     // Generada por un encargado
            ]);

            $table->enum('severidad', ['baja', 'media', 'alta', 'critica'])
                  ->default('media');

            // Relacionada con un estudiante (si aplica)
            $table->foreignId('student_id')
                  ->nullable()
                  ->constrained('students')
                  ->onDelete('set null');

            // Relacionada con una cámara (si aplica)
            $table->foreignId('camera_id')
                  ->nullable()
                  ->constrained('cameras')
                  ->onDelete('set null');

            // Relacionada con un acceso (si aplica)
            $table->foreignId('access_log_id')
                  ->nullable()
                  ->constrained('access_logs')
                  ->onDelete('set null');

            $table->string('titulo', 200)->comment('Título corto de la alerta');
            $table->text('descripcion')->comment('Descripción detallada');

            // Estado de la alerta
            $table->enum('estado', [
                'pendiente',   // No atendida
                'vista',       // Vista pero sin resolver
                'resuelta',    // Atendida y resuelta
                'ignorada'     // Marcada como falsa alarma
            ])->default('pendiente');

            // Notificaciones enviadas
            $table->boolean('notif_email_enviado')->default(false);
            $table->boolean('notif_whatsapp_enviado')->default(false);
            $table->boolean('notif_push_enviado')->default(false);
            $table->boolean('notif_websocket_enviado')->default(false);

            $table->timestamp('timestamp_evento')
                  ->comment('Cuándo ocurrió el evento que generó la alerta');
            $table->timestamp('vista_en')->nullable();
            $table->timestamp('resuelta_en')->nullable();

            $table->foreignId('resuelta_por')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');

            $table->text('notas_resolucion')->nullable();

            // Datos adicionales en JSON (flexible para distintos tipos)
            $table->json('metadata')->nullable()
                  ->comment('Datos extras según el tipo de alerta');

            $table->timestamps();

            // Índices
            $table->index('tipo');
            $table->index('estado');
            $table->index('severidad');
            $table->index('timestamp_evento');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alerts');
    }
};