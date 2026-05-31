<?php

namespace App\Services;

use App\Models\Order;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class OrderService
{
    public function __construct(
        protected OrderRepositoryInterface $orderRepository
    ) {}

    public function getOrders(
        ?string $search = null,
        ?string $status = null,
        ?string $paymentStatus = null,
        ?string $paymentMethod = null,
        bool $archived = false
    ): LengthAwarePaginator {
        return $this->orderRepository->getAll(
            search: $search,
            status: $status,
            paymentStatus: $paymentStatus,
            paymentMethod: $paymentMethod,
            archived: $archived
        );
    }

    public function findOrder(string $id): Order
    {
        return $this->orderRepository->findById($id);
    }

    public function updateStatus(string $id, string $status): Order
    {
        return $this->orderRepository->updateStatus($id, $status);
    }

    public function updatePaymentStatus(string $id, string $paymentStatus): Order
    {
        return $this->orderRepository->updatePaymentStatus($id, $paymentStatus);
    }

    public function archiveOrder(string $id): void
    {
        $this->orderRepository->archive($id);
    }

    public function restoreOrder(string $id): void
    {
        $this->orderRepository->restore($id);
    }

    public function getStatuses(): array
    {
        return ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];
    }

    public function getPaymentStatuses(): array
    {
        return ['pending', 'paid', 'failed', 'refunded'];
    }
}
