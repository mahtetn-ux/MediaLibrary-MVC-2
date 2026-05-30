<?php

namespace App\Model;

class User
{
    private ?int $id = null;
    private string $name;
    private string $email;
    private string $passwordHash;

    private function __construct() {}

    // ----------------------------
    // FACTORY: CREATE (REGISTRATION)
    // ----------------------------
    public static function create(string $name, string $email, string $passwordPlain): self
    {
        $user = new self();

        $user->setName($name);
        $user->setEmail($email);
        $user->setPassword($passwordPlain);

        return $user;
    }

    public static function fromArray(array $data): self
    {
        $user = new self();

        $user->id = $data['id'] ?? null;
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->passwordHash = $data['password'];

        return $user;
    }


    public function getId(): ?int
    {
        return $this->id;
    }
    public function getName(): string
    {
        return $this->name;
    }
    public function getEmail(): string
    {
        return $this->email;
    }
    public function setName(string $name): void
    {
        if (strlen($name) < 3) {
            throw new \InvalidArgumentException("Name too short");
        }

        $this->name = $name;
    }

    public function setEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException("Invalid email");
        }

        $this->email = $email;
    }

    private function setPassword(string $passwordPlain): void
    {
        if (strlen($passwordPlain) < 6) {
            throw new \InvalidArgumentException("Weak password");
        }

        $this->passwordHash = password_hash($passwordPlain, PASSWORD_BCRYPT);
    }

    public function verifyPassword(string $password): bool
    {
        return password_verify($password, $this->passwordHash);
    }

    public function getPasswordHash(): string
    {
        return $this->passwordHash;
    }
}
