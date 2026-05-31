<?php

namespace App\Repositories;

use App\Models\Order;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\Slider;
use App\Models\User;
use App\Repositories\Interfaces\DashboardRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DashboardRepository implements DashboardRepositoryInterface
{
    public function getBasicCounts(): array
    {
        return [
            'users'      => User::where('role', 'user')->count(),
            'categories' => Category::count(),
            'products'   => Product::count(),
            'orders'     => Order::count(),
            'reviews'    => Review::count(),
        ];
    }

    public function getRecentOrders(int $limit = 5): Collection
    {
        return Order::with('items')
            ->latest()
            ->take($limit)
            ->get();
    }

    public function getRevenue(): array
    {
        $base = Order::whereNotIn('status', ['cancelled']);

        return [
            'total' => (clone $base)->sum('total'),
            'today' => (clone $base)
                ->whereDate('created_at', today())
                ->sum('total'),
            'week'  => (clone $base)
                ->whereBetween('created_at', [
                    now()->startOfWeek(),
                    now()->endOfWeek(),
                ])
                ->sum('total'),
            'month' => (clone $base)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('total'),
        ];
    }

    public function getOrdersByStatus(): array
    {
        return Order::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
    }

    public function getOrdersByPayment(): array
    {
        return Order::select('payment_method', DB::raw('count(*) as count'))
            ->groupBy('payment_method')
            ->pluck('count', 'payment_method')
            ->toArray();
    }

    public function getMonthlyRevenue(int $months = 6): Collection
    {
        $data = collect();

        for ($i = $months - 1; $i >= 0; $i--) {
            $month = now()->subMonths($i);

            $data->push([
                'month'   => $month->format('M Y'),
                'revenue' => Order::whereMonth('created_at', $month->month)
                    ->whereYear('created_at', $month->year)
                    ->whereNotIn('status', ['cancelled'])
                    ->sum('total'),
                'orders'  => Order::whereMonth('created_at', $month->month)
                    ->whereYear('created_at', $month->year)
                    ->count(),
            ]);
        }

        return $data;
    }

    public function getTopProducts(int $limit = 5): Collection
    {
        return DB::table('order_items')
            ->select(
                'product_id',
                'product_name',
                'product_image',
                DB::raw('SUM(quantity) as total_sold'),
                DB::raw('SUM(total) as total_revenue')
            )
            ->groupBy('product_id', 'product_name', 'product_image')
            ->orderByDesc('total_sold')
            ->take($limit)
            ->get();
    }

    public function getTopCategories(int $limit = 5): Collection
    {
        return DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select(
                'categories.name',
                DB::raw('SUM(order_items.quantity) as total_sold'),
                DB::raw('SUM(order_items.total) as total_revenue')
            )
            ->groupBy('categories.name')
            ->orderByDesc('total_sold')
            ->take($limit)
            ->get();
    }

    public function getRecentUsers(int $limit = 5): Collection
    {
        return User::where('role', 'user')
            ->latest()
            ->take($limit)
            ->get();
    }

    public function getLowStockProducts(int $threshold = 10, int $limit = 5): Collection
    {
        return Product::where('stock', '<=', $threshold)
            ->where('stock', '>', 0)
            ->where('is_active', true)
            ->with('category')
            ->orderBy('stock')
            ->take($limit)
            ->get();
    }

    public function getOutOfStockCount(): int
    {
        return Product::where('stock', 0)
            ->where('is_active', true)
            ->count();
    }

    public function getReviewStats(): array
    {
        return [
            'total'    => Review::count(),
            'pending'  => Review::where('is_approved', false)->count(),
            'approved' => Review::where('is_approved', true)->count(),
            'avg'      => round(Review::where('is_approved', true)->avg('rating'), 1),
        ];
    }

    public function getOrderStats(): array
    {
        return [
            'today' => Order::whereDate('created_at', today())->count(),
            'week'  => Order::whereBetween('created_at', [
                now()->startOfWeek(),
                now()->endOfWeek(),
            ])->count(),
            'month' => Order::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
        ];
    }
}
