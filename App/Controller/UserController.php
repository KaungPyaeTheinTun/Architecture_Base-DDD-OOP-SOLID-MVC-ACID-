<?php

namespace App\Controller;

use App\Service\UserService;
use App\DTO\UserDTO;

class UserController
{
    public function __construct(
        private UserService $service
    ) {}

    public function showLogin(): void
    {
        $errors = $_SESSION['errors'] ?? [];
        $success = $_SESSION['success'] ?? '';

        unset($_SESSION['errors']);
        unset($_SESSION['success']);

        require BASE_PATH . '/view/auth/login.php';
    }

    public function showRegister(): void
    {
        $errors = $_SESSION['errors'] ?? [];

        unset($_SESSION['errors']);

        require BASE_PATH . '/view/auth/register.php';
    }
    
    public function login()
    {
        $dto = new UserDTO(
            email: $_POST['email'] ?? '',
            password: $_POST['password'] ?? ''
        );

        $result = $this->service->login($dto);

        if (isset($result['errors'])) {
            $errors = $result['errors'];
            require BASE_PATH . '/view/auth/login.php';
            return;
        }

        header('Location: ' . BASE_URL . '/Public/index.php?page=catalog');
        exit;
    }

    public function register()
    {
        $dto = new UserDTO(
            name: $_POST['name'] ?? '',
            email: $_POST['email'] ?? '',
            password: $_POST['password'] ?? ''
        );

        $result = $this->service->register($dto);

        if (isset($result['errors'])) {
            $errors = $result['errors'];
            require BASE_PATH . '/view/auth/register.php';
            return;
        }

        $_SESSION['success'] = 'Register successfully';

        header('Location: ' . BASE_URL . '/Public/index.php?page=login');
        exit;
    }

    public function logout()
    {
        $this->service->logout();

        header('Location: ' . BASE_URL . '/Public/index.php?page=login');
        exit;
    }
}
