<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class UserRepository implements UserRepositoryInterface
{
    public function __construct(
        protected User $model
    ) {}

    public function get(Request $request): Builder
    {
        return $this->model->query();
    }

    public function getAll(): Collection
    {
        return $this->model->all();
    }

    public function find(int $id): ?User
    {
        return $this->model->find($id);
    }

    public function findByEmail(string $email): ?User
    {
        return $this->model->where('email', $email)->first();
    }

    public function create(array $data): User
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): ?User
    {
        $model = $this->find($id);
        if ($model) {
            $model->update($data);

            return $model;
        }

        return null;
    }

    public function delete(int $id): bool
    {
        $model = $this->find($id);

        return $model ? $model->delete() : false;
    }

    public function verifyEmail(int $id): bool
    {
        return $this->update($id, [
            'email_verified_at' => now(),
        ]) !== null;
    }

    public function updatePassword(int $id, string $password): bool
    {
        return $this->update($id, [
            'password' => bcrypt($password),
        ]) !== null;
    }
}
