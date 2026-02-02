<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Autenticação do usuário
     * 
     * 
     * 
     * @param LoginRequest $request
     * @return JsonResponse
     */
    
    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $credentials = $request->validated();
            $authData = $this->authService->login($credentials);

            return response()->json([
                'success' => true,
                'message' => 'Login realizado com sucesso!',
                'data' => $authData
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data' => null
            ], 401);
        }
    }

    /**
     * Registra novo usuário no sistema
     * 
     * 
     * 
     * @param RegisterRequest $request
     * @return JsonResponse
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            $user = $this->authService->register($data);

            return response()->json([
                'success' => true,
                'message' => 'Usuário registrado com sucesso!',
                'data' => $user
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data' => null
            ], 400);
        }
    }
}