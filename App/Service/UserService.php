<?php

namespace App\Service;

use App\Repository\UserRepository;
use App\Request\RegisterRequest;
use App\Request\LoginRequest;
use App\Response\ServiceResponse;
use App\Contract\UserRepositoryInterface;
use App\Service\Validation\UserValidator;
use App\Model\User;
use App\DB\Database;

class UserService
{
    private UserRepository $repo;
    private UserValidator $validator;
    public function __construct(?UserRepositoryInterface $repo = null)
    {
        if ($repo === null) {
            $db = Database::getConnection();
            $repo = new UserRepository($db);
        }
        $this->repo = $repo;
        $this->validator = new UserValidator();
    }
    public function register(RegisterRequest $request): ServiceResponse
    {
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'confirm_password' => $request->confirmPassword
        ];

        // VALIDATE FIRST
        $errors = $this->validator->validateRegister($data);

        if (!empty($errors)) {
            return ServiceResponse::fail($errors);
        }

        // CHECK DUPLICATE EMAIL
        if ($this->repo->findByEmail($request->email)) {
            return ServiceResponse::fail([
                'email' => 'Email already used'
            ]);
        }

        // CREATE USER ONLY AFTER VALIDATION
        $user = User::create(
            $request->name,
            $request->email,
            $request->password
        );

        // SAVE
        $this->repo->insert([
            'name' => $user->getName(),
            'email' => $user->getEmail(),
            'password' => $user->getPasswordHash()
        ]);

        return ServiceResponse::success(
            null,
            'Registered successfully'
        );
    }
    public function login(LoginRequest $request): ServiceResponse
    {
        $data = [
            'email' => $request->email,
            'password' => $request->password
        ];

        $errors = $this->validator->validateLogin($data);

        if (!empty($errors)) {
            return ServiceResponse::fail($errors);
        }

        $user = $this->repo->findByEmail($request->email);

        if (!$user) {
            return ServiceResponse::fail([
                'email' => 'User not found'
            ]);
        }

        if (!$user->verifyPassword($request->password)) {
            return ServiceResponse::fail([
                'password' => 'Invalid password'
            ]);
        }

        return ServiceResponse::success(
            $user,
            'Login successful'
        );
    }
}
