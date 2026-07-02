<?php
// app/Presentation/Controllers/Api/V1/AuthController.php

namespace App\Presentation\Controllers\Api\V1;

use App\Presentation\Requests\LoginRequest;
use App\Infrastructure\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

/**
 * Controlador de Autenticación
 * Maneja login, logout y refresh de tokens JWT
 */
class AuthController extends Controller
{
    public function __construct()
    {
        // Todas las rutas excepto login requieren autenticación
        $this->middleware('auth:api')->except(['login']);
    }

    /**
     * Iniciar sesión y obtener token JWT
     * POST /api/v1/auth/login
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $credenciales = $request->only('email', 'password');

        // Intentar autenticar
        if (!$token = Auth::guard('api')->attempt($credenciales)) {
            return response()->json([
                'success' => false,
                'message' => 'Credenciales incorrectas. Verifica tu email y contraseña.',
            ], 401);
        }

        /** @var User $usuario */
        $usuario = Auth::guard('api')->user();

        // Verificar que el usuario esté activo
        if ($usuario->estado !== 'activo') {
            Auth::guard('api')->logout();
            return response()->json([
                'success' => false,
                'message' => 'Tu cuenta está ' . $usuario->estado . '. Contacta al administrador.',
            ], 403);
        }

        // Registrar el acceso
        $usuario->registrarAcceso($request->ip());

        return response()->json([
            'success' => true,
            'message' => '¡Bienvenido, ' . $usuario->name . '!',
            'data'    => [
                'token'      => $token,
                'token_type' => 'Bearer',
                'expires_in' => config('jwt.ttl') * 60, // En segundos
                'usuario'    => [
                    'id'     => $usuario->id,
                    'nombre' => $usuario->name,
                    'email'  => $usuario->email,
                    'rol'    => $usuario->getRoleNames()->first(),
                    'foto'   => $usuario->foto_perfil,
                ],
            ],
        ], 200);
    }

    /**
     * Cerrar sesión e invalidar el token
     * POST /api/v1/auth/logout
     */
    public function logout(): JsonResponse
    {
        Auth::guard('api')->logout();

        return response()->json([
            'success' => true,
            'message' => 'Sesión cerrada correctamente.',
        ]);
    }

    /**
     * Renovar el token JWT
     * POST /api/v1/auth/refresh
     */
    public function refresh(): JsonResponse
    {
        try {
            $nuevoToken = Auth::guard('api')->refresh();

            return response()->json([
                'success' => true,
                'data'    => [
                    'token'      => $nuevoToken,
                    'token_type' => 'Bearer',
                    'expires_in' => config('jwt.ttl') * 60,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'No se pudo renovar el token. Por favor inicia sesión de nuevo.',
            ], 401);
        }
    }

    /**
     * Obtener datos del usuario autenticado
     * GET /api/v1/auth/me
     */
    public function me(): JsonResponse
    {
        /** @var User $usuario */
        $usuario = Auth::guard('api')->user();

        return response()->json([
            'success' => true,
            'data'    => [
                'id'           => $usuario->id,
                'nombre'       => $usuario->name,
                'email'        => $usuario->email,
                'dni'          => $usuario->dni,
                'telefono'     => $usuario->telefono,
                'foto_perfil'  => $usuario->foto_perfil,
                'estado'       => $usuario->estado,
                'rol'          => $usuario->getRoleNames()->first(),
                'permisos'     => $usuario->getAllPermissions()->pluck('name'),
                'ultimo_acceso'=> $usuario->ultimo_acceso?->format('d/m/Y H:i:s'),
            ],
        ]);
    }
}