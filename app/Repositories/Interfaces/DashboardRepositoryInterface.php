<?php

namespace App\Repositories\Interfaces;

use Illuminate\Support\Collection;

interface DashboardRepositoryInterface
{
    public function getBasicCounts(): array;
    public function getRecentOrders(int $limit): Collection;
    public function getRevenue(): array;
    public function getOrdersByStatus(): array;
    public function getOrdersByPayment(): array;
    public function getMonthlyRevenue(int $months): Collection;
    public function getTopProducts(int $limit): Collection;
    public function getTopCategories(int $limit): Collection;
    public function getRecentUsers(int $limit): Collection;
    public function getLowStockProducts(int $threshold, int $limit): Collection;
    public function getOutOfStockCount(): int;
    public function getReviewStats(): array;
    public function getOrderStats(): array;
}
