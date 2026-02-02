<?php

namespace App\Repositories;

use Carbon\Carbon;

class UserRepository
{
    private static array $users = [
        [
            'id' => 1,
            'email' => 'admin@mds.gov.br',
            'dt_nascimento' => '1990-05-15',
            'created_at' => '2024-01-15 10:30:00',
        ],
        [
            'id' => 2,
            'email' => 'usuario@suas.gov.br',
            'dt_nascimento' => '1985-03-22',
            'created_at' => '2024-01-20 14:45:00',
        ],
        [
            'id' => 3,
            'email' => 'coordenador@redesuas.gov.br',
            'dt_nascimento' => '1988-11-08',
            'created_at' => '2024-02-01 09:15:00',
        ],
    ];

    public function findByEmail(string $email): ?array
    {
        foreach (self::$users as $user) {
            if ($user['email'] === $email) {
                return $user;
            }
        }

        return null;
    }

    public function validateCredentials(string $email, string $senha): bool
    {
        $user = $this->findByEmail($email);

        if (!$user) {
            return false;
        }
        return $senha === 'senha123';
    }
    public function create(array $data): array
    {
        $newUser = [
            'id' => count(self::$users) + 1,
            'email' => $data['email'],
            'password' => $data['password'],
            'dt_nascimento' => $data['dt_nascimento'],
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ];

        self::$users[] = $newUser;

        return $newUser;
    }

    public function getAll(): array
    {
        return array_map(function ($user) {
            return [
                'id' => $user['id'],
                'email' => $user['email'],
                'dt_nascimento' => $user['dt_nascimento'],
                'idade' => Carbon::parse($user['dt_nascimento'])->age,
                'created_at' => $user['created_at'],
            ];
        }, self::$users);
    }
    public function emailExists(string $email): bool
    {
        return $this->findByEmail($email) !== null;
    }
}
