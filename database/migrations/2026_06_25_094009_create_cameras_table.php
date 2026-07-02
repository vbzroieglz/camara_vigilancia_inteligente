<?php
// database/migrations/2024_01_01_000006_create_cameras_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabla de cámaras de seguridad
     * Registra todas las cámaras conectadas al sistema
     */
    public function up(): void
    {
        Schema::create('cameras', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100)->comment('Nombre descriptivo ej: Cámara Entrada Principal');
            $table->string('codigo', 20)->unique()->comment('Código único ej: CAM-001');
            $table->string('ubicacion', 200)->comment('Descripción de dónde está físicamente');
            $table->string('rtsp_url')->comment('URL del stream RTSP ej: rtsp://192.168.1.100/stream');
            $table->string('ip_address', 45)->nullable()->comment('IP de la cámara');
            $table->string('marca', 50)->nullable()->comment('Marca de la cámara');
            $table->string('modelo', 50)->nullable()->comment('Modelo de la cámara');

            // Configuración de detección
            $table->json('roi_coordinates')->nullable()
                  ->comment('Coordenadas de la Región de Interés [x1,y1,x2,y2]');
            $table->decimal('confianza_minima', 4, 2)->default(0.60)
                  ->comment('Confianza mínima de detección 0.0-1.0');
            $table->integer('fps_procesamiento')->default(15)
                  ->comment('Frames por segundo a procesar');
            $table->enum('resolucion', ['480p', '720p', '1080p', '4K'])->default('720p');

            // Tipo de cámara según ubicación
            $table->enum('tipo', [
                'entrada_principal',
                'entrada_secundaria',
                'pasillo',
                'area_comun',
                'exterior',
                'otro'
            ])->default('otro');

            // Estado de la cámara
            $table->enum('estado', [
                'activa',        // Funcionando correctamente
                'inactiva',      // Deshabilitada manualmente
                'sin_senal',     // No responde al ping
                'error',         // Error de configuración
                'mantenimiento'  // En mantenimiento
            ])->default('inactiva');

            $table->boolean('procesamiento_activo')->default(false)
                  ->comment('Si el microservicio Python está procesando esta cámara');

            $table->timestamp('ultimo_frame_at')->nullable()
                  ->comment('Cuándo llegó el último frame procesado');
            $table->timestamp('ultima_deteccion_at')->nullable()
                  ->comment('Cuándo fue la última detección');

            $table->text('notas')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cameras');
    }
};