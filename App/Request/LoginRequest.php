<?php

namespace App\Request;

class LoginRequest
{
    public function __construct(
        public string $email,
        public string $password
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            trim($data['email'] ?? ''),
            trim($data['password'] ?? '')
        );
    }
}
