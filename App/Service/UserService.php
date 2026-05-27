<?php

namespace App\Service;

use App\Contract\UserRepositoryInterface;
use App\Validation\Validator;
use App\Request\RegisterRequest;
use App\Request\LoginRequest;
use App\Model\UserModel;

class UserService
{
    public function __construct(
        private UserRepositoryInterface $userRepo,
        private Validator $validator
    ) {}

    public function register(UserModel $user): array
    {
        $data = $user->toArray();

        $rules = RegisterRequest::rules();

        if (!$this->validator->validate($data, $rules)) {
            return ['errors' => $this->validator->errors()];
        }

        $this->userRepo->create([
            'name' => $user->getName(),
            'email' => $user->getEmail(),
            'password' => password_hash($user->getPassword(), PASSWORD_BCRYPT)
        ]);

        return ['success' => true];
    }

    public function login(UserModel $user): array
    {
        $userData = [
            'email' => $user->getEmail(),
            'password' => $user->getPassword()
        ];

        $rules = LoginRequest::rules();

        if (!$this->validator->validate($userData, $rules)) {
            return ['errors' => $this->validator->errors()];
        }

        $user = $this->userRepo->findByEmail($userData['email']);

        if (!$user || !password_verify($userData['password'], $user['password'])) {
            return [
                'errors' => [
                    'auth' => ['Invalid email or password']
                ]
            ];
        }

        $_SESSION['user'] = $user;

        return ['success' => true];
    }

    public function logout()
    {
        unset($_SESSION['user']);
        session_destroy();
    }
}
