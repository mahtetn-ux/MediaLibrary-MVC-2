<?php

namespace App\Contract;

use App\Model\User;

interface UserRepositoryInterface extends BaseInterface
{
    public function findByEmail(string $email): ?User;

    public function findById(int $id): ?User;
}
