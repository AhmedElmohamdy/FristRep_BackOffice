<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class UserRepository implements UserRepositoryInterface
{
    public function getAll(bool $archived = false, ?string $search = null): LengthAwarePaginator
    {
        $query = User::where('role', 'user');

        if ($archived) {
            $query->onlyTrashed();
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return $query->latest()->paginate(15);
    }

    public function findById(string $id): User
    {
        return User::where('role', 'user')
            ->withTrashed()
            ->findOrFail($id);
    }

    public function update(string $id, array $data): User
    {
        $user = $this->findById($id);

        $user->update([
            'name'  => $data['name'],
            'email' => $data['email'],
            ...(!empty($data['password']) ? ['password' => $data['password']] : []),
        ]);

        return $user;
    }

    public function archive(string $id): void
    {
        $this->findById($id)->delete();
    }

    public function restore(string $id): void
    {
        User::where('role', 'user')
            ->onlyTrashed()
            ->findOrFail($id)
            ->restore();
    }
}
