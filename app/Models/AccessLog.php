<?php
// app/Infrastructure/Models/AccessLog.php

namespace App\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Modelo de Registro de Acceso
 * Representa cada entrada o salida de un estudiante
 */
class AccessLog extends Model
{
    use HasFactory;

    protected $table = 'access_logs';

    protected $fillable = [
        'student_id',
        'camera_id',
        'detection_event_id',
        'tipo_evento',
        'metodo_registro',
        'timestamp_evento',
        'dentro_horario',
        'alerta_generada',
        'foto_acceso',
        'confianza_identificacion',
        'registrado_por',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'timestamp_evento'        => 'datetime',
            'dentro_horario'          => 'boolean',
            'alerta_generada'         => 'boolean',
            'confianza_identificacion' => 'decimal:4',
        ];
    }

    // ==========================================
    // RELACIONES
    // ==========================================

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function camera()
    {
        return $this->belongsTo(Camera::class);
    }

    public function detectionEvent()
    {
        return $this->belongsTo(DetectionEvent::class);
    }

    public function registradoPor()
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }

    // ==========================================
    // SCOPES
    // ==========================================

    /** Solo entradas */
    public function scopeEntradas($query)
    {
        return $query->where('tipo_evento', 'entrada');
    }

    /** Solo salidas */
    public function scopeSalidas($query)
    {
        return $query->where('tipo_evento', 'salida');
    }

    /** Solo accesos fuera de horario */
    public function scopeFueraDeHorario($query)
    {
        return $query->where('dentro_horario', false);
    }

    /** Accesos de hoy */
    public function scopeDeHoy($query)
    {
        return $query->whereDate('timestamp_evento', today());
    }

    /** Accesos en un rango de fechas */
    public function scopeEntreFechas($query, $inicio, $fin)
    {
        return $query->whereBetween('timestamp_evento', [$inicio, $fin]);
    }
}