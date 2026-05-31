<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Interfaces\AdminRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class AdminRepository implements AdminRepositoryInterface
{
    public function getAll(bool $archived = false, ?string $search = null): LengthAwarePaginator
    {
        $query = User::where('role', 'admin');

        if ($archived) {
            $query->onlyTrashed();
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return $query->latest()->paginate(10);
    }

    public function findById(string $id): User
    {
        return User::where('role', 'admin')
            ->withTrashed()
            ->findOrFail($id);
    }

    public function create(array $data): User
    {
        return User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'],
            'role'     => 'admin',
        ]);
    }

    public function update(string $id, array $data): User
    {
        $admin = $this->findById($id);

        $admin->update([
            'name'  => $data['name'],
            'email' => $data['email'],
            ...(!empty($data['password']) ? ['password' => $data['password']] : []),
        ]);

        return $admin;
    }

    public function archive(string $id): void
    {
        $admin = $this->findById($id);

        abort_if(
            $admin->id === auth()->id(),
            403,
            'You cannot archive yourself.'
        );

        $admin->delete();
    }

    public function restore(string $id): void
    {
        User::where('role', 'admin')
            ->onlyTrashed()
            ->findOrFail($id)
            ->restore();
    }
}
