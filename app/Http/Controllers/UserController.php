<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Lista todos os usuários registrados no sistema
     * Requer autenticação (header X-User-Email)
     * 
     * 
     * 
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $users = $this->userService->getAllUsers();

            return response()->json([
                'success' => true,
                'message' => 'Usuários recuperados com sucesso.',
                'data' => [
                    'total' => count($users),
                    'usuarios' => $users
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao recuperar usuários: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }
}