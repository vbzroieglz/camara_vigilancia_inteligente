<?php
// app/Infrastructure/Models/Camera.php

namespace App\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Modelo de Cámara de Seguridad
 */
class Camera extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'cameras';

    protected $fillable = [
        'nombre',
        'codigo',
        'ubicacion',
        'rtsp_url',
        'ip_address',
        'marca',
        'modelo',
        'roi_coordinates',
        'confianza_minima',
        'fps_procesamiento',
        'resolucion',
        'tipo',
        'estado',
        'procesamiento_activo',
        'ultimo_frame_at',
        'ultima_deteccion_at',
        'notas',
    ];

    protected function casts(): array
    {
        return [
            'roi_coordinates'      => 'array', // JSON → Array PHP automático
            'procesamiento_activo' => 'boolean',
            'ultimo_frame_at'      => 'datetime',
            'ultima_deteccion_at'  => 'datetime',
            'confianza_minima'     => 'decimal:2',
        ];
    }

    // ==========================================
    // RELACIONES
    // ==========================================

    public function detectionEvents()
    {
        return $this->hasMany(DetectionEvent::class);
    }

    public function accessLogs()
    {
        return $this->hasMany(AccessLog::class);
    }

    // ==========================================
    // MÉTODOS
    // ==========================================

    /** ¿La cámara está funcionando? */
    public function estaActiva(): bool
    {
        return $this->estado === 'activa' && $this->procesamiento_activo;
    }

    /** Actualiza el timestamp del último frame recibido */
    public function registrarFrame(): void
    {
        $this->update(['ultimo_frame_at' => now()]);
    }
}