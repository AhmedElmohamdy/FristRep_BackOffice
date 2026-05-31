<?php

namespace App\Repositories;

use App\Models\Order;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class OrderRepository implements OrderRepositoryInterface
{
    public function getAll(
        ?string $search = null,
        ?string $status = null,
        ?string $paymentStatus = null,
        ?string $paymentMethod = null,
        bool $archived = false
    ): LengthAwarePaginator {
        $query = Order::with(['user', 'items']);

        if ($archived) {
            $query->onlyTrashed();
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($paymentStatus) {
            $query->where('payment_status', $paymentStatus);
        }

        if ($paymentMethod) {
            $query->where('payment_method', $paymentMethod);
        }

        return $query->latest()->paginate(15);
    }

    public function findById(string $id): Order
    {
        return Order::with(['user', 'items.product'])
            ->withTrashed()
            ->findOrFail($id);
    }

    public function updateStatus(string $id, string $status): Order
    {
        $order = $this->findById($id);
        $order->update(['status' => $status]);
        return $order;
    }

    public function updatePaymentStatus(string $id, string $paymentStatus): Order
    {
        $order = $this->findById($id);
        $order->update(['payment_status' => $paymentStatus]);
        return $order;
    }

    public function archive(string $id): void
    {
        $this->findById($id)->delete();
    }

    public function restore(string $id): void
    {
        Order::onlyTrashed()->findOrFail($id)->restore();
    }
}
