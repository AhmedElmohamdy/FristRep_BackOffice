<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class UserService
{
    public function __construct(
        protected UserRepositoryInterface $userRepository
    ) {}

    public function getUsers(bool $archived = false, ?string $search = null): LengthAwarePaginator
    {
        return $this->userRepository->getAll(
            archived: $archived,
            search: $search
        );
    }

    public function findUser(string $id): User
    {
        return $this->userRepository->findById($id);
    }

    public function updateUser(string $id, array $data): User
    {
        return $this->userRepository->update($id, $data);
    }

    public function archiveUser(string $id): void
    {
        $this->userRepository->archive($id);
    }

    public function restoreUser(string $id): void
    {
        $this->userRepository->restore($id);
    }
}
