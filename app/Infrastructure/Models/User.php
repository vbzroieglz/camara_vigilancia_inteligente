<?php
// app/Infrastructure/Models/User.php

namespace App\Infrastructure\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Modelo de Usuario del sistema
 * Implementa JWTSubject para autenticación con JWT
 * Usa HasRoles de Spatie para gestión de roles y permisos
 */
class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable, HasRoles, SoftDeletes;

    // Nombre de la tabla
    protected $table = 'users';

    // Guard para Spatie Permission
    protected $guard_name = 'api';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'name',
        'email',
        'password',
        'dni',
        'telefono',
        'foto_perfil',
        'estado',
        'ultimo_acceso',
        'ultimo_ip',
        'fcm_token',
    ];

    // Campos ocultos en las respuestas JSON
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Conversiones automáticas de tipos
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'ultimo_acceso'     => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ==========================================
    // IMPLEMENTACIÓN DE JWTSubject
    // ==========================================

    /**
     * Obtiene el identificador para el JWT
     */
    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    /**
     * Datos adicionales que se incluyen en el JWT
     */
    public function getJWTCustomClaims(): array
    {
        return [
            'rol'    => $this->roles->first()?->name,
            'nombre' => $this->name,
        ];
    }

    // ==========================================
    // RELACIONES
    // ==========================================

    /**
     * Perfil de estudiante asociado (si el usuario es estudiante)
     */
    public function student()
    {
        return $this->hasOne(Student::class);
    }

    /**
     * Logs de auditoría de este usuario
     */
    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    // ==========================================
    // MÉTODOS DE AYUDA
    // ==========================================

    /**
     * Verifica si el usuario es administrador
     */
    public function esAdministrador(): bool
    {
        return $this->hasRole('administrador');
    }

    /**
     * Verifica si el usuario es encargado de residencia
     */
    public function esEncargado(): bool
    {
        return $this->hasRole('encargado_residencia');
    }

    /**
     * Verifica si el usuario es estudiante
     */
    public function esEstudiante(): bool
    {
        return $this->hasRole('estudiante');
    }

    /**
     * Actualiza el registro de último acceso
     */
    public function registrarAcceso(string $ip): void
    {
        $this->update([
            'ultimo_acceso' => now(),
            'ultimo_ip'     => $ip,
        ]);
    }
}