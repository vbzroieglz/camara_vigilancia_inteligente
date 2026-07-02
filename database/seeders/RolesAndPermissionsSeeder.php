<?php
// database/seeders/RolesAndPermissionsSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

/**
 * Seeder de Roles y Permisos
 * Define todos los permisos del sistema organizados por módulo
 */
class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar caché de permisos
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // ==========================================
        // DEFINICIÓN DE PERMISOS POR MÓDULO
        // ==========================================
        $permisos = [

            // Módulo: Estudiantes
            ['name' => 'estudiantes.ver',       'modulo' => 'Estudiantes', 'descripcion' => 'Ver lista de estudiantes'],
            ['name' => 'estudiantes.crear',     'modulo' => 'Estudiantes', 'descripcion' => 'Crear nuevo estudiante'],
            ['name' => 'estudiantes.editar',    'modulo' => 'Estudiantes', 'descripcion' => 'Editar datos de estudiante'],
            ['name' => 'estudiantes.eliminar',  'modulo' => 'Estudiantes', 'descripcion' => 'Eliminar/desactivar estudiante'],
            ['name' => 'estudiantes.importar',  'modulo' => 'Estudiantes', 'descripcion' => 'Importar estudiantes desde CSV'],
            ['name' => 'estudiantes.exportar',  'modulo' => 'Estudiantes', 'descripcion' => 'Exportar lista de estudiantes'],
            ['name' => 'estudiantes.biometrico','modulo' => 'Estudiantes', 'descripcion' => 'Gestionar datos biométricos'],

            // Módulo: Accesos
            ['name' => 'accesos.ver',           'modulo' => 'Accesos', 'descripcion' => 'Ver historial de accesos'],
            ['name' => 'accesos.registrar',     'modulo' => 'Accesos', 'descripcion' => 'Registrar acceso manualmente'],
            ['name' => 'accesos.propio',        'modulo' => 'Accesos', 'descripcion' => 'Ver propio historial de accesos'],

            // Módulo: Cámaras
            ['name' => 'camaras.ver',           'modulo' => 'Cámaras', 'descripcion' => 'Ver lista de cámaras'],
            ['name' => 'camaras.crear',         'modulo' => 'Cámaras', 'descripcion' => 'Registrar nueva cámara'],
            ['name' => 'camaras.editar',        'modulo' => 'Cámaras', 'descripcion' => 'Editar configuración de cámara'],
            ['name' => 'camaras.eliminar',      'modulo' => 'Cámaras', 'descripcion' => 'Eliminar cámara del sistema'],
            ['name' => 'camaras.monitoreo',     'modulo' => 'Cámaras', 'descripcion' => 'Ver feed en vivo de cámaras'],

            // Módulo: Alertas
            ['name' => 'alertas.ver',           'modulo' => 'Alertas', 'descripcion' => 'Ver alertas del sistema'],
            ['name' => 'alertas.gestionar',     'modulo' => 'Alertas', 'descripcion' => 'Resolver o ignorar alertas'],
            ['name' => 'alertas.crear',         'modulo' => 'Alertas', 'descripcion' => 'Crear alertas manuales'],
            ['name' => 'alertas.propias',       'modulo' => 'Alertas', 'descripcion' => 'Ver propias notificaciones'],

            // Módulo: Reportes
            ['name' => 'reportes.ver',          'modulo' => 'Reportes', 'descripcion' => 'Ver reportes del sistema'],
            ['name' => 'reportes.generar',      'modulo' => 'Reportes', 'descripcion' => 'Generar nuevos reportes'],
            ['name' => 'reportes.exportar',     'modulo' => 'Reportes', 'descripcion' => 'Descargar reportes en PDF/Excel'],
            ['name' => 'reportes.propio',       'modulo' => 'Reportes', 'descripcion' => 'Ver propio reporte individual'],

            // Módulo: Horarios
            ['name' => 'horarios.ver',          'modulo' => 'Horarios', 'descripcion' => 'Ver horarios configurados'],
            ['name' => 'horarios.gestionar',    'modulo' => 'Horarios', 'descripcion' => 'Crear y editar horarios'],
            ['name' => 'horarios.permisos',     'modulo' => 'Horarios', 'descripcion' => 'Otorgar permisos especiales'],

            // Módulo: Visitantes
            ['name' => 'visitantes.ver',        'modulo' => 'Visitantes', 'descripcion' => 'Ver registro de visitantes'],
            ['name' => 'visitantes.registrar',  'modulo' => 'Visitantes', 'descripcion' => 'Registrar nuevo visitante'],

            // Módulo: Usuarios
            ['name' => 'usuarios.ver',          'modulo' => 'Usuarios', 'descripcion' => 'Ver lista de usuarios'],
            ['name' => 'usuarios.crear',        'modulo' => 'Usuarios', 'descripcion' => 'Crear usuarios del sistema'],
            ['name' => 'usuarios.editar',       'modulo' => 'Usuarios', 'descripcion' => 'Editar usuarios'],
            ['name' => 'usuarios.eliminar',     'modulo' => 'Usuarios', 'descripcion' => 'Eliminar usuarios'],
            ['name' => 'usuarios.roles',        'modulo' => 'Usuarios', 'descripcion' => 'Asignar roles a usuarios'],

            // Módulo: Auditoría
            ['name' => 'auditoria.ver',         'modulo' => 'Auditoría', 'descripcion' => 'Ver logs de auditoría'],

            // Módulo: Sistema
            ['name' => 'sistema.configurar',    'modulo' => 'Sistema', 'descripcion' => 'Configurar parámetros del sistema'],
            ['name' => 'sistema.mantenimiento', 'modulo' => 'Sistema', 'descripcion' => 'Activar modo mantenimiento'],
            ['name' => 'dashboard.ver',         'modulo' => 'Dashboard', 'descripcion' => 'Ver dashboard principal'],
        ];

        // Crear todos los permisos
        foreach ($permisos as $permiso) {
            Permission::create([
                'name'        => $permiso['name'],
                'guard_name'  => 'api',
                'descripcion' => $permiso['descripcion'],
                'modulo'      => $permiso['modulo'],
            ]);
        }

        // ==========================================
        // CREAR ROLES Y ASIGNAR PERMISOS
        // ==========================================

        // ROL 1: Administrador del Sistema (acceso total)
        $rolAdmin = Role::create([
            'name'       => 'administrador',
            'guard_name' => 'api',
            'descripcion'=> 'Administrador con acceso total al sistema',
            'color'      => '#EF4444', // Rojo
        ]);
        // El administrador recibe TODOS los permisos
        $rolAdmin->givePermissionTo(Permission::all());

        // ROL 2: Encargado de Residencia
        $rolEncargado = Role::create([
            'name'       => 'encargado_residencia',
            'guard_name' => 'api',
            'descripcion'=> 'Encargado de la residencia universitaria',
            'color'      => '#F59E0B', // Amarillo
        ]);
        $rolEncargado->givePermissionTo([
            'dashboard.ver',
            'estudiantes.ver', 'estudiantes.crear', 'estudiantes.editar',
            'estudiantes.exportar', 'estudiantes.biometrico',
            'accesos.ver', 'accesos.registrar',
            'camaras.ver', 'camaras.monitoreo',
            'alertas.ver', 'alertas.gestionar', 'alertas.crear',
            'reportes.ver', 'reportes.generar', 'reportes.exportar',
            'horarios.ver', 'horarios.gestionar', 'horarios.permisos',
            'visitantes.ver', 'visitantes.registrar',
        ]);

        // ROL 3: Estudiante Residente
        $rolEstudiante = Role::create([
            'name'       => 'estudiante',
            'guard_name' => 'api',
            'descripcion'=> 'Estudiante residente de la residencia',
            'color'      => '#3B82F6', // Azul
        ]);
        $rolEstudiante->givePermissionTo([
            'accesos.propio',
            'alertas.propias',
            'reportes.propio',
        ]);

        $this->command->info('✅ Roles y permisos creados exitosamente');
    }
}