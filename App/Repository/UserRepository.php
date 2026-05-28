<?php

namespace App\Repository;

use App\Model\User;
use PDO;

class UserRepository extends BaseRepository
{
    public function __construct(PDO $db)
    {
        parent::__construct($db, 'users');
    }

    public function findByEmail(string $email): ?User
    {
        $data = $this->execute(
            "SELECT * FROM users WHERE email = ?",
            [$email]
        )->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }
        return User::fromArray($data);
    }


    public function findById(int $id): ?User
    {
        $data = $this->fetchOne(
            "SELECT * FROM users WHERE id = ?",
            [$id]
        );

        return $data ? User::fromArray($data) : null;
    }
}
