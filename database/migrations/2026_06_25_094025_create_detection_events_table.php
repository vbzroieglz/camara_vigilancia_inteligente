<?php
// database/migrations/2024_01_01_000007_create_detection_events_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabla de eventos de detección
     * Cada vez que YOLOv8 detecta y/o identifica a alguien se registra aquí
     * Esta tabla puede crecer mucho, tiene índices optimizados
     */
    public function up(): void
    {
        Schema::create('detection_events', function (Blueprint $table) {
            $table->id();

            $table->foreignId('camera_id')
                  ->constrained('cameras')
                  ->onDelete('cascade')
                  ->comment('Cámara que detectó el evento');

            $table->foreignId('student_id')
                  ->nullable()
                  ->constrained('students')
                  ->onDelete('set null')
                  ->comment('Estudiante identificado (null si no se reconoció)');

            // Resultado de la detección
            $table->enum('tipo_deteccion', [
                'facial',        // Identificado por rostro
                'marcha',        // Identificado por patrón de marcha
                'facial_marcha', // Ambos métodos coincidieron
                'desconocido'    // Persona detectada pero no identificada
            ])->comment('Método por el que fue identificado');

            $table->decimal('confianza_facial', 5, 4)->nullable()
                  ->comment('Confianza del reconocimiento facial 0.0-1.0');
            $table->decimal('confianza_marcha', 5, 4)->nullable()
                  ->comment('Confianza del reconocimiento de marcha 0.0-1.0');
            $table->decimal('confianza_deteccion', 5, 4)->nullable()
                  ->comment('Confianza general de YOLO para la bounding box');

            // Coordenadas del bounding box en el frame
            $table->integer('bbox_x1')->nullable();
            $table->integer('bbox_y1')->nullable();
            $table->integer('bbox_x2')->nullable();
            $table->integer('bbox_y2')->nullable();

            // Archivo de imagen capturada
            $table->string('imagen_capturada')->nullable()
                  ->comment('Ruta de la imagen del frame donde se detectó');
            $table->string('imagen_rostro_recortado')->nullable()
                  ->comment('Recorte del rostro detectado');

            // Timestamp exacto de la detección
            $table->timestamp('detectado_en')->useCurrent()
                  ->comment('Momento exacto de la detección');

            // Track ID del objeto en el video (para seguimiento entre frames)
            $table->string('track_id', 50)->nullable()
                  ->comment('ID de tracking entre frames consecutivos');

            $table->boolean('procesado')->default(false)
                  ->comment('Si ya se procesó para generar access_log');

            $table->timestamps();

            // Índices para consultas frecuentes
            $table->index('detectado_en');
            $table->index(['camera_id', 'detectado_en']);
            $table->index(['student_id', 'detectado_en']);
            $table->index('tipo_deteccion');
            $table->index('procesado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detection_events');
    }
};