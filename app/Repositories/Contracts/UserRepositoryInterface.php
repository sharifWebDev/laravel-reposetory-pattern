<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Model;

interface UserRepositoryInterface extends BaseRepositoryInterface
{
    public function findByEmail(string $email): ?Model;

    public function verifyEmail(int $id): bool;

    public function updatePassword(int $id, string $password): bool;
}
