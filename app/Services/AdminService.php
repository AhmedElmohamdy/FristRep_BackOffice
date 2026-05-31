<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Interfaces\AdminRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class AdminService
{
    public function __construct(
        protected AdminRepositoryInterface $adminRepository
    ) {}

    public function getAdmins(bool $archived = false, ?string $search = null): LengthAwarePaginator
    {
        return $this->adminRepository->getAll(
            archived: $archived,
            search: $search
        );
    }

    public function createAdmin(array $data): User
    {
        return $this->adminRepository->create($data);
    }

    public function findAdmin(string $id): User
    {
        return $this->adminRepository->findById($id);
    }

    public function updateAdmin(string $id, array $data): User
    {
        return $this->adminRepository->update($id, $data);
    }

    public function archiveAdmin(string $id): void
    {
        $this->adminRepository->archive($id);
    }

    public function restoreAdmin(string $id): void
    {
        $this->adminRepository->restore($id);
    }
}
