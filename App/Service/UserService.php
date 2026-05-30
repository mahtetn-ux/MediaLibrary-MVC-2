<?php

namespace App\Service;

use App\Repository\UserRepository;
use App\Request\RegisterRequest;
use App\Request\LoginRequest;
use App\Response\ServiceResponse;
use App\Contract\UserRepositoryInterface;
use App\Service\Validation\UserValidator;
use App\Exception\ValidationException;
use App\DTO\UserDTO;
use App\Model\User;
use App\DB\Database;
use App\Exception\AuthenticationException;
use App\Mapper\UserMapper;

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

        $this->validator->validateRegister($data);

        if ($this->repo->findByEmail($request->email)) {
            throw new ValidationException([
                'email' => 'Email already used'
            ]);
        }

        $user = User::create(
            $request->name,
            $request->email,
            $request->password
        );

        $this->repo->insert([
            'name' => $user->getName(),
            'email' => $user->getEmail(),
            'password' => $user->getPasswordHash()
        ]);

        return ServiceResponse::success($user);
    }

    public function login(LoginRequest $request): ServiceResponse
    {
        // $errors = $this->validator->validateLogin([
        //     'email' => $request->email,
        //     'password' => $request->password
        // ]);
        $data = [
            'email' => $request->email,
            'password' => $request->password
        ];

        $this->validator->validateLogin($data);

        // if (!empty($errors)) {
        //     return ServiceResponse::fail($errors);
        // }

        $user = $this->repo->findByEmail($request->email);

        if (!$user) {
            throw new AuthenticationException('User not found');
        }

        if (!$user->verifyPassword($request->password)) {
            throw new AuthenticationException('Invalid password');
        }

        return ServiceResponse::success(UserMapper::toDTO($user), 'Login successful');
    }
}
