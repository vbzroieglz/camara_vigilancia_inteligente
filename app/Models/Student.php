<?php
// app/Infrastructure/Models/Student.php

namespace App\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

/**
 * Modelo de Estudiante Residente
 */
class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'students';

    protected $fillable = [
        'user_id',
        'room_id',
        'codigo_estudiante',
        'carrera',
        'facultad',
        'ciclo',
        'anno_ingreso',
        'fecha_nacimiento',
        'genero',
        'ciudad_origen',
        'departamento_origen',
        'contacto_emergencia_nombre',
        'contacto_emergencia_telefono',
        'contacto_emergencia_relacion',
        'estado_residencia',
        'fecha_ingreso_residencia',
        'fecha_salida_residencia',
        'codigo_qr',
        'categoria_horario',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha_nacimiento'         => 'date',
            'fecha_ingreso_residencia' => 'date',
            'fecha_salida_residencia'  => 'date',
        ];
    }

    // ==========================================
    // BOOT: Acciones automáticas
    // ==========================================

    protected static function boot(): void
    {
        parent::boot();

        // Generar código QR único automáticamente al crear
        static::creating(function (Student $student) {
            if (empty($student->codigo_qr)) {
                $student->codigo_qr = 'UPEU-' . strtoupper(Str::random(12));
            }
        });
    }

    // ==========================================
    // RELACIONES
    // ==========================================

    /** Usuario del sistema asociado */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Habitación asignada */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /** Perfil biométrico */
    public function biometricProfile(): HasOne
    {
        return $this->hasOne(BiometricProfile::class);
    }

    /** Historial de accesos (entradas y salidas) */
    public function accessLogs(): HasMany
    {
        return $this->hasMany(AccessLog::class);
    }

    /** Alertas relacionadas con este estudiante */
    public function alerts(): HasMany
    {
        return $this->hasMany(Alert::class);
    }

    /** Visitas que ha recibido */
    public function visitorLogs(): HasMany
    {
        return $this->hasMany(VisitorLog::class);
    }

    /** Permisos especiales */
    public function specialPermissions(): HasMany
    {
        return $this->hasMany(StudentSpecialPermission::class);
    }

    // ==========================================
    // SCOPES (Filtros reutilizables)
    // ==========================================

    /** Solo estudiantes activos */
    public function scopeActivos($query)
    {
        return $query->where('estado_residencia', 'activo');
    }

    /** Filtrar por carrera */
    public function scopeDeCarrera($query, string $carrera)
    {
        return $query->where('carrera', $carrera);
    }

    // ==========================================
    // MÉTODOS DE ACCESO
    // ==========================================

    /**
     * Obtiene el último acceso registrado
     */
    public function ultimoAcceso(): ?AccessLog
    {
        return $this->accessLogs()->latest('timestamp_evento')->first();
    }

    /**
     * ¿El estudiante está actualmente dentro de la residencia?
     * Se determina por el último registro de acceso
     */
    public function estaAdentro(): bool
    {
        $ultimo = $this->ultimoAcceso();

        if (!$ultimo) {
            return false; // Sin registros, asumimos que está adentro
        }

        return $ultimo->tipo_evento === 'entrada';
    }

    /**
     * Verifica si tiene un permiso especial activo hoy
     */
    public function tienePermisoEspecial(): bool
    {
        return $this->specialPermissions()
                    ->where('estado', 'activo')
                    ->where('fecha_inicio', '<=', today())
                    ->where('fecha_fin', '>=', today())
                    ->exists();
    }

    /**
     * Nombre completo desde el usuario relacionado
     */
    public function getNombreCompletoAttribute(): string
    {
        return $this->user->name ?? 'Sin nombre';
    }
}