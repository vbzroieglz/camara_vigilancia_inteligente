<?php

namespace App\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BiometricProfile extends Model
{
    use HasFactory;

    protected $table = 'biometric_profiles';

    protected $guarded = [];

    protected $casts = [
        'student_id' => 'integer',
        'face_encoding' => 'array',
        'gait_features' => 'array',
        'confidence_threshold' => 'float',
        'is_active' => 'boolean',
        'last_trained_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}