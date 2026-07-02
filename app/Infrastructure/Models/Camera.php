<?php

namespace App\Infrastructure\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Camera extends Model
{
    use HasFactory;

    protected $table = 'cameras';

    protected $fillable = [
        'nombre',
        'codigo',
        'ubicacion',
        'rtsp_url',
        'ip_address',
        'marca',
        'modelo',
        'tipo',
        'estado',
        'resolucion',
        'confianza_minima',
        'fps_procesamiento',
        'procesamiento_activo',
        'roi_coordinates',
    ];

    protected $casts = [
        'confianza_minima' => 'float',
        'fps_procesamiento' => 'integer',
        'procesamiento_activo' => 'boolean',

        // IMPORTANTE: convierte el array a JSON automáticamente
        'roi_coordinates' => 'array',

        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}