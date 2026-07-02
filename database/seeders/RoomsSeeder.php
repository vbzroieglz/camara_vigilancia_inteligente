<?php
// database/seeders/RoomsSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Infrastructure\Models\Room;

/**
 * Seeder de Habitaciones
 * Crea habitaciones de ejemplo para la residencia UPeU Juliaca
 */
class RoomsSeeder extends Seeder
{
    public function run(): void
    {
        $habitaciones = [];

        // Bloque A - Piso 1 (habitaciones dobles)
        foreach (range(1, 10) as $num) {
            $habitaciones[] = [
                'numero'    => 'A-1' . str_pad($num, 2, '0', STR_PAD_LEFT),
                'piso'      => '1',
                'bloque'    => 'A',
                'tipo'      => 'doble',
                'capacidad' => 2,
                'estado'    => 'ocupada',
            ];
        }

        // Bloque A - Piso 2
        foreach (range(1, 10) as $num) {
            $habitaciones[] = [
                'numero'    => 'A-2' . str_pad($num, 2, '0', STR_PAD_LEFT),
                'piso'      => '2',
                'bloque'    => 'A',
                'tipo'      => 'doble',
                'capacidad' => 2,
                'estado'    => 'ocupada',
            ];
        }

        // Bloque B - Piso 1 (habitaciones triples)
        foreach (range(1, 8) as $num) {
            $habitaciones[] = [
                'numero'    => 'B-1' . str_pad($num, 2, '0', STR_PAD_LEFT),
                'piso'      => '1',
                'bloque'    => 'B',
                'tipo'      => 'triple',
                'capacidad' => 3,
                'estado'    => 'ocupada',
            ];
        }

        // Habitaciones disponibles
        $habitaciones[] = [
            'numero'    => 'A-301',
            'piso'      => '3',
            'bloque'    => 'A',
            'tipo'      => 'individual',
            'capacidad' => 1,
            'estado'    => 'disponible',
        ];

        foreach ($habitaciones as $hab) {
            Room::create($hab);
        }

        $this->command->info('✅ ' . count($habitaciones) . ' habitaciones creadas');
    }
}