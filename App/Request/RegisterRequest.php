<?php

namespace App\Request;

class RegisterRequest
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
        public string $confirmPassword
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            trim($data['name'] ?? ''),
            trim($data['email'] ?? ''),
            trim($data['password'] ?? ''),
            trim($data['confirm_password'] ?? '')
        );
    }
}
