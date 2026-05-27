<?php

namespace App\Service;

use App\Contract\UserRepositoryInterface;
use App\Validation\Validator;
use App\Request\RegisterRequest;
use App\Request\LoginRequest;

class UserService
{
    public function __construct(
        private UserRepositoryInterface $userRepo,
        private Validator $validator
    ) {}

    public function register($name, $email, $password)
    {
        $data = compact('name', 'email', 'password');

        $rules = RegisterRequest::rules();

        if (!$this->validator->validate($data, $rules)) {
            return ['errors' => $this->validator->errors()];
        }

        $this->userRepo->create([
            'name'     => $name,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_BCRYPT),
        ]);

        return ['success' => true];
    }

    public function login($email, $password)
    {
        $data = compact('email', 'password');

        $rules = LoginRequest::rules();

        if (!$this->validator->validate($data, $rules)) {
            return ['errors' => $this->validator->errors()];
        }

        $user = $this->userRepo->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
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
