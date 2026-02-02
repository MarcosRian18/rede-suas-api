<?php

namespace App\Services;

use App\Repositories\UserRepository;
use Carbon\Carbon;

class AuthService
{
    protected UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Realiza autenticação do usuário
     * 
     * @param array $credentials
     * @return array
     * @throws \Exception
     */
    public function login(array $credentials): array
    {
        $email = $credentials['email'];
        $senha = $credentials['password'];

        if (!$this->userRepository->validateCredentials($email, $senha)) {
            throw new \Exception('E-mail ou senha inválidos.');
        }

        $user = $this->userRepository->findByEmail($email);

        if (!$user) {
            throw new \Exception('Usuário não encontrado.');
        }

        return [
            'email' => $user['email'],
            'authenticated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * Registra novo usuário
     * 
     * @param array $data
     * @return array
     * @throws \Exception
     */
    public function register(array $data): array
    {
        if ($this->userRepository->emailExists($data['email'])) {
            throw new \Exception('Este e-mail já está cadastrado no sistema.');
        }

        $idade = Carbon::parse($data['dt_nascimento'])->age;
        
        if ($idade < 18) {
            throw new \Exception('Você deve ter pelo menos 18 anos para se registrar.');
        }

        $user = $this->userRepository->create($data);

        return [
            'id' => $user['id'],
            'email' => $user['email'],
            'dt_nascimento' => $user['dt_nascimento'],
            'created_at' => $user['created_at'],
        ];
    }
}