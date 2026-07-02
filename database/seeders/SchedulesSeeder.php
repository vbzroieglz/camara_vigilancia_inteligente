<?php
// database/seeders/SchedulesSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Infrastructure\Models\Schedule;

/**
 * Seeder de Horarios Permitidos
 */
class SchedulesSeeder extends Seeder
{
    public function run(): void
    {
        $horarios = [
            [
                'nombre'          => 'Horario Normal - Días de Semana',
                'descripcion'     => 'Horario estándar de lunes a viernes para estudiantes normales',
                'categoria'       => 'normal',
                'dias_semana'     => [1, 2, 3, 4, 5], // Lun-Vie
                'hora_salida_min' => '06:00:00',
                'hora_salida_max' => '22:00:00',
                'hora_retorno_max'=> '23:00:00',
                'activo'          => true,
            ],
            [
                'nombre'          => 'Horario Normal - Fin de Semana',
                'descripcion'     => 'Horario de sábado y domingo para estudiantes normales',
                'categoria'       => 'normal',
                'dias_semana'     => [6, 7], // Sáb-Dom
                'hora_salida_min' => '07:00:00',
                'hora_salida_max' => '23:00:00',
                'hora_retorno_max'=> '23:59:00',
                'activo'          => true,
            ],
            [
                'nombre'          => 'Horario Especial - Días de Semana',
                'descripcion'     => 'Horario ampliado para estudiantes con categoría especial (internos de medicina, etc.)',
                'categoria'       => 'especial',
                'dias_semana'     => [1, 2, 3, 4, 5],
                'hora_salida_min' => '05:00:00',
                'hora_salida_max' => '23:30:00',
                'hora_retorno_max'=> '23:59:00',
                'activo'          => true,
            ],
        ];

        foreach ($horarios as $horario) {
            Schedule::create($horario);
        }

        $this->command->info('✅ ' . count($horarios) . ' horarios configurados');
    }
}