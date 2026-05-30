<?php

namespace App\Service;

use App\DTO\UserDTO;
use App\Mapper\UserMapper;
use App\Request\LoginRequest;
use App\Request\RegisterRequest;
use App\Validation\Validator;
use App\Contract\UserRepositoryInterface;

class UserService
{
    public function __construct(
        private UserRepositoryInterface $userRepo,
        private Validator $validator
    ) {}

    public function register(UserDTO $dto): array
    {
        $user = UserMapper::toModel($dto);

        $data = $user->toArray();

        if (!$this->validator->validate($data, RegisterRequest::rules())) {
            return [
                'errors' => $this->validator->errors()
            ];
        }

        $this->userRepo->create([
            'name' => $user->getName(),
            'email' => $user->getEmail(),
            'password' => password_hash(
                $user->getPassword(),
                PASSWORD_BCRYPT
            )
        ]);

        return ['success' => true];
    }

    public function login(UserDTO $dto): array
    {
        $user = UserMapper::toModel($dto);

        $data = [
            'email' => $user->getEmail(),
            'password' => $user->getPassword()
        ];

        if (!$this->validator->validate($data, LoginRequest::rules())) {
            return [
                'errors' => $this->validator->errors()
            ];
        }

        $dbUser = $this->userRepo->findByEmail($user->getEmail());

        if (
            !$dbUser ||
            !password_verify(
                $user->getPassword(),
                $dbUser['password']
            )
        ) {
            return [
                'errors' => [
                    'auth' => ['Invalid email or password']
                ]
            ];
        }

        // Map DB row to a DTO and store only safe fields in session
        $userDto = UserMapper::toDTO($dbUser);
        $_SESSION['user'] = [
            'name' => $userDto->name,
            'email' => $userDto->email
        ];

        return ['success' => true];
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        session_destroy();
    }
}
