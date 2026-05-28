<?php

namespace App\Controller;

use App\Service\UserService;
use App\Request\LoginRequest;
use App\Request\RegisterRequest;

class AuthController
{
    public function __construct(private UserService $service)
    {
        $this->service = $service;
    }

    public function login(): void
    {
        $section = "login";
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $request = LoginRequest::fromArray($_POST);
            $response = $this->service->login($request);

            if ($response->success) {
                $user = $response->data;

                session_start();
                $_SESSION['user_id'] = $user->getId();
                $_SESSION['user_name'] = $user->getName();

                header("Location: index.php?page=catalog");
                exit;
            }

            $error = $response->errors;
        }

        require BASE_PATH . '/view/login.php';
    }

    public function register(): void
    {
        $section = "register";
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $request = RegisterRequest::fromArray($_POST);
            $response = $this->service->register($request);

            if ($response->success) {
                header("Location: index.php?page=login");
                exit;
            }

            $error = $response->errors;
        }

        require BASE_PATH . '/view/register.php';
    }
    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION = [];
        session_destroy();
        header("Location: index.php?page=login");
        exit;
    }
}
