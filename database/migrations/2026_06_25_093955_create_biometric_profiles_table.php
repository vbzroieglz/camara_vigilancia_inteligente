<?php
// database/migrations/2024_01_01_000005_create_biometric_profiles_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabla de perfiles biométricos
     * Almacena los datos encriptados de reconocimiento facial y de marcha
     * IMPORTANTE: Los vectores de características se encriptan con AES-256
     */
    public function up(): void
    {
        Schema::create('biometric_profiles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                  ->constrained('students')
                  ->onDelete('cascade')
                  ->comment('Estudiante al que pertenece este perfil');

            // Reconocimiento facial
            $table->text('face_encoding_encrypted')->nullable()
                  ->comment('Vector facial de 128 dimensiones cifrado con AES-256');
            $table->string('face_model_version', 20)->nullable()
                  ->comment('Versión del modelo usado para generar el encoding');
            $table->integer('face_samples_count')->default(0)
                  ->comment('Número de fotos usadas para entrenar');
            $table->decimal('face_confidence_threshold', 5, 4)->default(0.6000)
                  ->comment('Umbral de confianza mínimo para reconocimiento facial');
            $table->timestamp('face_trained_at')->nullable()
                  ->comment('Cuándo se entrenó el modelo facial');

            // Reconocimiento de marcha (Gait)
            $table->text('gait_encoding_encrypted')->nullable()
                  ->comment('Vector de características de marcha cifrado con AES-256');
            $table->string('gait_model_version', 20)->nullable();
            $table->integer('gait_samples_count')->default(0)
                  ->comment('Número de videos de marcha usados para entrenar');
            $table->decimal('gait_confidence_threshold', 5, 4)->default(0.7000);
            $table->timestamp('gait_trained_at')->nullable();

            // Rutas de archivos de muestra (las fotos y videos reales)
            $table->string('fotos_muestra_path')->nullable()
                  ->comment('Carpeta donde se guardan las fotos de entrenamiento');
            $table->string('videos_marcha_path')->nullable()
                  ->comment('Carpeta donde se guardan los videos de marcha');

            // Estado del perfil
            $table->enum('estado', [
                'sin_datos',     // Recién creado, sin biométricos
                'entrenando',    // En proceso de entrenamiento
                'activo',        // Entrenado y funcionando
                'desactualizado',// Necesita reentrenamiento
                'error'          // Error en el entrenamiento
            ])->default('sin_datos');

            // Checksum para verificar integridad de los datos
            $table->string('checksum', 64)->nullable()
                  ->comment('SHA-256 para verificar integridad del perfil');

            $table->timestamps();

            // Un estudiante solo tiene un perfil biométrico
            $table->unique('student_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biometric_profiles');
    }
};