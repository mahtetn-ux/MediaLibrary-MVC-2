<?php

namespace App\Controller;

use App\Service\UserService;
use App\Request\LoginRequest;
use App\Request\RegisterRequest;

class AuthController extends BaseController
{
    public function __construct(
        private UserService $service
    ) {}

    public function login(): void
    {
        $section = "login";

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $request = LoginRequest::fromArray($_POST);

            $response = $this->service->login($request);

            $this->loginUser($response->data);

            $this->redirect("index.php?page=catalog");
        }

        $this->view('login', compact('section'));
    }

    public function register(): void
    {
        $section = "register";

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $request = RegisterRequest::fromArray($_POST);

            $this->service->register($request);

            $this->redirectWithSuccess(
                "index.php?page=register",
                "Registration successful!"
            );
        }

        $this->view('register', compact('section'));
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();

        $this->redirect("index.php?page=login");
    }
}
