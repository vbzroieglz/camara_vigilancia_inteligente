<?php
// database/seeders/CamerasSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Infrastructure\Models\Camera;

/**
 * Seeder de Cámaras de Seguridad
 */
class CamerasSeeder extends Seeder
{
    public function run(): void
    {
        $camaras = [
            [
                'nombre'              => 'Cámara Entrada Principal',
                'codigo'              => 'CAM-001',
                'ubicacion'           => 'Puerta principal de la residencia - vista exterior',
                'rtsp_url'            => 'rtsp://192.168.1.101:554/stream1',
                'ip_address'          => '192.168.1.101',
                'marca'               => 'Hikvision',
                'modelo'              => 'DS-2CD2143G2-I',
                'tipo'                => 'entrada_principal',
                'estado'              => 'activa',
                'resolucion'          => '1080p',
                'confianza_minima'    => 0.60,
                'fps_procesamiento'   => 15,
                'procesamiento_activo'=> false,
                'roi_coordinates'     => [0, 100, 1920, 980], // x1,y1,x2,y2
            ],
            [
                'nombre'              => 'Cámara Pasillo Bloque A',
                'codigo'              => 'CAM-002',
                'ubicacion'           => 'Pasillo principal del Bloque A, primer piso',
                'rtsp_url'            => 'rtsp://192.168.1.102:554/stream1',
                'ip_address'          => '192.168.1.102',
                'marca'               => 'Hikvision',
                'modelo'              => 'DS-2CD2143G2-I',
                'tipo'                => 'pasillo',
                'estado'              => 'activa',
                'resolucion'          => '720p',
                'confianza_minima'    => 0.65,
                'fps_procesamiento'   => 10,
                'procesamiento_activo'=> false,
                'roi_coordinates'     => null,
            ],
            [
                'nombre'              => 'Cámara Comedor',
                'codigo'              => 'CAM-003',
                'ubicacion'           => 'Área del comedor de la residencia',
                'rtsp_url'            => 'rtsp://192.168.1.103:554/stream1',
                'ip_address'          => '192.168.1.103',
                'marca'               => 'Dahua',
                'modelo'              => 'IPC-HDW2831T-AS',
                'tipo'                => 'area_comun',
                'estado'              => 'activa',
                'resolucion'          => '720p',
                'confianza_minima'    => 0.60,
                'fps_procesamiento'   => 10,
                'procesamiento_activo'=> false,
                'roi_coordinates'     => null,
            ],
            [
                'nombre'              => 'Cámara Entrada Bloque B',
                'codigo'              => 'CAM-004',
                'ubicacion'           => 'Entrada al Bloque B de habitaciones',
                'rtsp_url'            => 'rtsp://192.168.1.104:554/stream1',
                'ip_address'          => '192.168.1.104',
                'marca'               => 'Hikvision',
                'modelo'              => 'DS-2CD2085G1-I',
                'tipo'                => 'entrada_secundaria',
                'estado'              => 'sin_senal', // Para probar estados diferentes
                'resolucion'          => '1080p',
                'confianza_minima'    => 0.60,
                'fps_procesamiento'   => 15,
                'procesamiento_activo'=> false,
                'roi_coordinates'     => null,
            ],
        ];

        foreach ($camaras as $camara) {
            Camera::create($camara);
        }

        $this->command->info('✅ ' . count($camaras) . ' cámaras registradas');
    }
}