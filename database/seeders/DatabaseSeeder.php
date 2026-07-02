<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Seeder principal que ejecuta todos los seeders en orden
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🚀 Iniciando carga de datos de prueba...');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');

        // ORDEN IMPORTANTE: respetar las dependencias (foreign keys)
        $this->call([
            RolesAndPermissionsSeeder::class, // 1. Primero roles y permisos
            RoomsSeeder::class,               // 2. Habitaciones
            UsersSeeder::class,               // 3. Usuarios y estudiantes
            CamerasSeeder::class,             // 4. Cámaras
            SchedulesSeeder::class,           // 5. Horarios
        ]);

        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('✅ Todos los datos de prueba cargados correctamente');
    }
}