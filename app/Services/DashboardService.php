<?php

namespace App\Services;

use App\Repositories\Interfaces\DashboardRepositoryInterface;
use Illuminate\Support\Collection;

class DashboardService
{
    public function __construct(
        protected DashboardRepositoryInterface $dashboardRepository
    ) {
    }

    public function getDashboardData(): array
    {
        $counts = $this->dashboardRepository->getBasicCounts();

        return [
            // Counts
            'stats' => array_merge($counts, [
                'recent_orders' => $this->dashboardRepository->getRecentOrders(5),
            ]),

            // Revenue
            'revenue' => $this->dashboardRepository->getRevenue(),

            // Orders
            'ordersByStatus' => $this->dashboardRepository->getOrdersByStatus(),
            'ordersByPayment' => $this->dashboardRepository->getOrdersByPayment(),
            'orderStats' => $this->dashboardRepository->getOrderStats(),

            // Charts
            'monthlyRevenue' => $this->dashboardRepository->getMonthlyRevenue(6),

            // Top Lists
            'topProducts' => $this->dashboardRepository->getTopProducts(5),
            'topCategories' => $this->dashboardRepository->getTopCategories(5),

            // Users
            'recentUsers' => $this->dashboardRepository->getRecentUsers(5),

            // Stock
            'lowStock' => $this->dashboardRepository->getLowStockProducts(10, 5),
            'outOfStock' => $this->dashboardRepository->getOutOfStockCount(),

            // Reviews
            'reviewStats' => $this->dashboardRepository->getReviewStats(),
        ];
    }
}
