<?php

namespace App\Repositories\Interfaces;

use App\Models\Order;
use Illuminate\Pagination\LengthAwarePaginator;

interface OrderRepositoryInterface
{
    public function getAll(
        ?string $search,
        ?string $status,
        ?string $paymentStatus,
        ?string $paymentMethod,
        bool $archived
    ): LengthAwarePaginator;
    public function findById(string $id): Order;
    public function updateStatus(string $id, string $status): Order;
    public function updatePaymentStatus(string $id, string $paymentStatus): Order;
    public function archive(string $id): void;
    public function restore(string $id): void;
}
