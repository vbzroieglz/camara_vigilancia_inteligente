<?php
// database/seeders/UsersSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Infrastructure\Models\User;
use App\Infrastructure\Models\Student;

/**
 * Seeder de Usuarios de Prueba
 */
class UsersSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================================
        // USUARIO ADMINISTRADOR
        // ==========================================
        $admin = User::create([
            'name'     => 'Administrador Sistema UPeU',
            'email'    => 'admin@upeu.edu.pe',
            'password' => Hash::make('Admin1234!'),
            'dni'      => '12345678',
            'telefono' => '951234567',
            'estado'   => 'activo',
        ]);
        $admin->assignRole('administrador');

        // ==========================================
        // ENCARGADO DE RESIDENCIA
        // ==========================================
        $encargado = User::create([
            'name'     => 'María Elena Quispe Torres',
            'email'    => 'encargado@upeu.edu.pe',
            'password' => Hash::make('Encargado1234!'),
            'dni'      => '87654321',
            'telefono' => '952345678',
            'estado'   => 'activo',
        ]);
        $encargado->assignRole('encargado_residencia');

        // ==========================================
        // ESTUDIANTES DE PRUEBA
        // ==========================================
        $estudiantesData = [
            [
                'user' => [
                    'name'     => 'Carlos Alberto Mamani Flores',
                    'email'    => 'carlos.mamani@upeu.edu.pe',
                    'password' => Hash::make('Estudiante1234!'),
                    'dni'      => '74123456',
                    'telefono' => '953456789',
                    'estado'   => 'activo',
                ],
                'student' => [
                    'room_id'                      => 1,
                    'codigo_estudiante'            => '2021100001',
                    'carrera'                      => 'Ingeniería de Sistemas',
                    'facultad'                     => 'Facultad de Ingeniería y Arquitectura',
                    'ciclo'                        => 7,
                    'anno_ingreso'                 => 2021,
                    'fecha_nacimiento'             => '2002-03-15',
                    'genero'                       => 'masculino',
                    'ciudad_origen'               => 'Puno',
                    'departamento_origen'          => 'Puno',
                    'contacto_emergencia_nombre'   => 'Rosa Flores de Mamani',
                    'contacto_emergencia_telefono' => '951111111',
                    'contacto_emergencia_relacion' => 'madre',
                    'estado_residencia'            => 'activo',
                    'fecha_ingreso_residencia'     => '2021-03-01',
                    'categoria_horario'            => 'normal',
                ],
            ],
            [
                'user' => [
                    'name'     => 'Ana Lucia Huanca Ccopa',
                    'email'    => 'ana.huanca@upeu.edu.pe',
                    'password' => Hash::make('Estudiante1234!'),
                    'dni'      => '74234567',
                    'telefono' => '954567890',
                    'estado'   => 'activo',
                ],
                'student' => [
                    'room_id'                      => 2,
                    'codigo_estudiante'            => '2022100002',
                    'carrera'                      => 'Contabilidad',
                    'facultad'                     => 'Facultad de Ciencias Empresariales',
                    'ciclo'                        => 5,
                    'anno_ingreso'                 => 2022,
                    'fecha_nacimiento'             => '2003-07-22',
                    'genero'                       => 'femenino',
                    'ciudad_origen'               => 'Juliaca',
                    'departamento_origen'          => 'Puno',
                    'contacto_emergencia_nombre'   => 'Pedro Huanca',
                    'contacto_emergencia_telefono' => '952222222',
                    'contacto_emergencia_relacion' => 'padre',
                    'estado_residencia'            => 'activo',
                    'fecha_ingreso_residencia'     => '2022-03-01',
                    'categoria_horario'            => 'normal',
                ],
            ],
            [
                'user' => [
                    'name'     => 'Juan Pablo Ticona Apaza',
                    'email'    => 'juan.ticona@upeu.edu.pe',
                    'password' => Hash::make('Estudiante1234!'),
                    'dni'      => '74345678',
                    'telefono' => '955678901',
                    'estado'   => 'activo',
                ],
                'student' => [
                    'room_id'                      => 1,
                    'codigo_estudiante'            => '2020100003',
                    'carrera'                      => 'Medicina Humana',
                    'facultad'                     => 'Facultad de Ciencias de la Salud',
                    'ciclo'                        => 9,
                    'anno_ingreso'                 => 2020,
                    'fecha_nacimiento'             => '2001-11-08',
                    'genero'                       => 'masculino',
                    'ciudad_origen'               => 'Cusco',
                    'departamento_origen'          => 'Cusco',
                    'contacto_emergencia_nombre'   => 'Luis Ticona',
                    'contacto_emergencia_telefono' => '953333333',
                    'contacto_emergencia_relacion' => 'padre',
                    'estado_residencia'            => 'activo',
                    'fecha_ingreso_residencia'     => '2020-03-01',
                    'categoria_horario'            => 'especial',
                ],
            ],
        ];

        foreach ($estudiantesData as $data) {
            $user = User::create($data['user']);
            $user->assignRole('estudiante');

            $student = new Student($data['student']);
            $student->user_id = $user->id;
            $student->save();

            // Crear perfil biométrico vacío
            $student->biometricProfile()->create([
                'estado' => 'sin_datos',
            ]);
        }

        $this->command->info('✅ Usuarios creados:');
        $this->command->info('   👤 admin@upeu.edu.pe / Admin1234!');
        $this->command->info('   👤 encargado@upeu.edu.pe / Encargado1234!');
        $this->command->info('   👤 carlos.mamani@upeu.edu.pe / Estudiante1234!');
        $this->command->info('   👤 ana.huanca@upeu.edu.pe / Estudiante1234!');
        $this->command->info('   👤 juan.ticona@upeu.edu.pe / Estudiante1234!');
    }
}