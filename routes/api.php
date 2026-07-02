<?php
// routes/api.php

use Illuminate\Support\Facades\Route;
use App\Presentation\Controllers\Api\V1\AuthController;
use App\Presentation\Controllers\Api\V1\StudentController;
use App\Presentation\Controllers\Api\V1\CameraController;
use App\Presentation\Controllers\Api\V1\AccessLogController;
use App\Presentation\Controllers\Api\V1\AlertController;
use App\Presentation\Controllers\Api\V1\DashboardController;

/*
|--------------------------------------------------------------------------
| API Routes - Sistema de Residencia UPeU
|--------------------------------------------------------------------------
| Prefijo: /api/v1
| Middleware: throttle para rate limiting
*/

Route::prefix('v1')->group(function () {

    // ==========================================
    // RUTAS PÚBLICAS (sin autenticación)
    // ==========================================
    Route::prefix('auth')->group(function () {
        Route::post('login',   [AuthController::class, 'login'])->name('auth.login');
    });

    // ==========================================
    // RUTAS PROTEGIDAS (requieren JWT válido)
    // ==========================================
    Route::middleware('auth:api')->group(function () {

        // Auth
        Route::prefix('auth')->group(function () {
            Route::post('logout',  [AuthController::class, 'logout'])->name('auth.logout');
            Route::post('refresh', [AuthController::class, 'refresh'])->name('auth.refresh');
            Route::get('me',       [AuthController::class, 'me'])->name('auth.me');
        });

        // Dashboard
        Route::get('dashboard/estadisticas', [DashboardController::class, 'estadisticas'])
             ->name('dashboard.estadisticas');
        Route::get('dashboard/actividad-reciente', [DashboardController::class, 'actividadReciente'])
             ->name('dashboard.actividad');

        // Estudiantes (próximo paso)
        Route::apiResource('estudiantes', StudentController::class);
        Route::post('estudiantes/importar', [StudentController::class, 'importar'])
             ->name('estudiantes.importar');

        // Cámaras (próximo paso)
        Route::apiResource('camaras', CameraController::class);

        // Registros de acceso
        Route::apiResource('accesos', AccessLogController::class)->only(['index', 'store', 'show']);

        // Alertas
        Route::apiResource('alertas', AlertController::class)->only(['index', 'show', 'update']);
    });
});