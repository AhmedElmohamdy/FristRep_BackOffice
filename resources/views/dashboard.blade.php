<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
            <span class="text-sm text-gray-400">{{ now()->format('l, M d Y') }}</span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Welcome Banner --}}
            <div class="bg-gradient-to-r from-blue-700 to-blue-500 rounded-xl p-6 flex items-center justify-between shadow-sm">
                <div>
                    <h3 class="text-lg font-semibold text-white">
                        Welcome back, {{ Auth::user()->name }} 👋
                    </h3>
                    <p class="text-sm text-blue-100 mt-1">
                        Here's what's happening in your store today.
                    </p>
                </div>
                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-white/20 text-white border border-white/30">
                    {{ ucfirst(Auth::user()->role) }}
                </span>
            </div>

            {{-- ── Revenue Cards ─────────────────────── --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-green-500">
                    <p class="text-xs text-gray-500 uppercase font-semibold tracking-wider">Total Revenue</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">
                        ${{ number_format($revenue['total'], 2) }}
                    </p>
                    <p class="text-xs text-gray-400 mt-1">All time</p>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-blue-500">
                    <p class="text-xs text-gray-500 uppercase font-semibold tracking-wider">This Month</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">
                        ${{ number_format($revenue['month'], 2) }}
                    </p>
                    <p class="text-xs text-gray-400 mt-1">{{ now()->format('F Y') }}</p>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-purple-500">
                    <p class="text-xs text-gray-500 uppercase font-semibold tracking-wider">This Week</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">
                        ${{ number_format($revenue['week'], 2) }}
                    </p>
                    <p class="text-xs text-gray-400 mt-1">
                        {{ now()->startOfWeek()->format('M d') }} – {{ now()->endOfWeek()->format('M d') }}
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-orange-500">
                    <p class="text-xs text-gray-500 uppercase font-semibold tracking-wider">Today</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">
                        ${{ number_format($revenue['today'], 2) }}
                    </p>
                    <p class="text-xs text-gray-400 mt-1">{{ now()->format('M d, Y') }}</p>
                </div>

            </div>

            {{-- ── Stats Cards ────────────────────────── --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2">

                @php
                    $cards = [
                        ['label'=>'Users',      'value'=>$stats['users'],      'route'=>'users.index',      'color'=>'purple', 'icon'=>'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                        ['label'=>'Categories', 'value'=>$stats['categories'], 'route'=>'categories.index', 'color'=>'green',  'icon'=>'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z'],
                        ['label'=>'Products',   'value'=>$stats['products'],   'route'=>'products.index',   'color'=>'yellow', 'icon'=>'M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4'],
                        ['label'=>'Orders',     'value'=>$stats['orders'],     'route'=>'orders.index',     'color'=>'orange', 'icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                        ['label'=>'Reviews',    'value'=>$stats['reviews'],    'route'=>'reviews.index',    'color'=>'pink',   'icon'=>'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z'],
                    ];
                @endphp

                @foreach($cards as $card)
                    <a href="{{ route($card['route']) }}"
                        class="bg-white rounded-xl shadow-sm p-4 flex flex-col items-center text-center hover:shadow-md transition group">
                        <div class="p-3 bg-{{ $card['color'] }}-100 rounded-lg group-hover:bg-{{ $card['color'] }}-200 transition mb-2">
                            <svg class="w-5 h-5 text-{{ $card['color'] }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $card['icon'] }}"/>
                            </svg>
                        </div>
                        <p class="text-2xl font-bold text-gray-800">{{ $card['value'] }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $card['label'] }}</p>
                    </a>
                @endforeach

            </div>

            {{-- ── Orders & Revenue Analytics ──────────── --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Orders by Status --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h4 class="text-sm font-semibold text-gray-700 mb-5">Orders by Status</h4>
                    @php
                        $statusColors = [
                            'pending'    => ['bg'=>'bg-yellow-100', 'text'=>'text-yellow-700', 'bar'=>'bg-yellow-400'],
                            'confirmed'  => ['bg'=>'bg-blue-100',   'text'=>'text-blue-700',   'bar'=>'bg-blue-400'],
                            'processing' => ['bg'=>'bg-purple-100', 'text'=>'text-purple-700', 'bar'=>'bg-purple-400'],
                            'shipped'    => ['bg'=>'bg-teal-100',   'text'=>'text-teal-700',   'bar'=>'bg-teal-400'],
                            'delivered'  => ['bg'=>'bg-green-100',  'text'=>'text-green-700',  'bar'=>'bg-green-400'],
                            'cancelled'  => ['bg'=>'bg-red-100',    'text'=>'text-red-700',    'bar'=>'bg-red-400'],
                        ];
                        $totalOrders = array_sum($ordersByStatus) ?: 1;
                    @endphp
                    <div class="space-y-3">
                        @foreach($statusColors as $status => $colors)
                            @php $count = $ordersByStatus[$status] ?? 0; @endphp
                            <div class="flex items-center gap-3">
                                <span class="w-24 text-xs font-semibold {{ $colors['text'] }} capitalize">
                                    {{ ucfirst($status) }}
                                </span>
                                <div class="flex-1 bg-gray-100 rounded-full h-2">
                                    <div class="{{ $colors['bar'] }} h-2 rounded-full transition-all"
                                        style="width: {{ ($count / $totalOrders) * 100 }}%"></div>
                                </div>
                                <span class="text-xs font-bold text-gray-600 w-8 text-right">{{ $count }}</span>
                            </div>
                        @endforeach
                    </div>

                    {{-- Order Stats Today / Week / Month --}}
                    <div class="grid grid-cols-3 gap-3 mt-6 pt-5 border-t border-gray-100">
                        <div class="text-center">
                            <p class="text-xl font-bold text-gray-800">{{ $orderStats['today'] }}</p>
                            <p class="text-xs text-gray-400 mt-1">Today</p>
                        </div>
                        <div class="text-center border-x border-gray-100">
                            <p class="text-xl font-bold text-gray-800">{{ $orderStats['week'] }}</p>
                            <p class="text-xs text-gray-400 mt-1">This Week</p>
                        </div>
                        <div class="text-center">
                            <p class="text-xl font-bold text-gray-800">{{ $orderStats['month'] }}</p>
                            <p class="text-xs text-gray-400 mt-1">This Month</p>
                        </div>
                    </div>
                </div>

                {{-- Monthly Revenue Chart --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h4 class="text-sm font-semibold text-gray-700 mb-5">Revenue — Last 6 Months</h4>
                    @php
                        $maxRevenue = $monthlyRevenue->max('revenue') ?: 1;
                    @endphp
                    <div class="flex items-end gap-2 h-40">
                        @foreach($monthlyRevenue as $month)
                            @php $height = ($month['revenue'] / $maxRevenue) * 100; @endphp
                            <div class="flex-1 flex flex-col items-center gap-1 group">
                                <span class="text-xs text-gray-500 font-semibold opacity-0 group-hover:opacity-100 transition">
                                    ${{ number_format($month['revenue']) }}
                                </span>
                                <div class="w-full bg-blue-500 rounded-t-md transition-all hover:bg-blue-600"
                                    style="height: {{ max($height, 4) }}%"
                                    title="${{ number_format($month['revenue']) }}">
                                </div>
                                <span class="text-xs text-gray-400">{{ explode(' ', $month['month'])[0] }}</span>
                            </div>
                        @endforeach
                    </div>

                    {{-- Payment Methods --}}
                    <div class="mt-5 pt-5 border-t border-gray-100">
                        <p class="text-xs font-semibold text-gray-500 mb-3 uppercase">Payment Methods</p>
                        <div class="flex gap-4">
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-green-400"></div>
                                <span class="text-xs text-gray-600">Cash on Delivery</span>
                                <span class="text-xs font-bold text-gray-800">
                                    {{ $ordersByPayment['cash_on_delivery'] ?? 0 }}
                                </span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-red-400"></div>
                                <span class="text-xs text-gray-600">Vodafone Cash</span>
                                <span class="text-xs font-bold text-gray-800">
                                    {{ $ordersByPayment['vodafone_cash'] ?? 0 }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ── Top Products & Categories ─────────── --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Top Selling Products --}}
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <h4 class="text-sm font-semibold text-gray-700">Top Selling Products</h4>
                        <a href="{{ route('products.index') }}" class="text-xs text-blue-600 hover:underline">
                            View all
                        </a>
                    </div>
                    <div class="divide-y divide-gray-50">
                        @forelse($topProducts as $i => $product)
                            <div class="px-6 py-3 flex items-center gap-4 hover:bg-gray-50 transition">
                                <span class="text-sm font-bold text-gray-400 w-5">{{ $i + 1 }}</span>
                                <div class="w-10 h-10 rounded-lg overflow-hidden border border-gray-100 shrink-0">
                                    @if($product->product_image)
                                        <img src="{{ Storage::url($product->product_image) }}"
                                            alt="{{ $product->product_name }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-gray-100 flex items-center justify-center">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-800 truncate">
                                        {{ $product->product_name }}
                                    </p>
                                    <p class="text-xs text-gray-400">
                                        {{ $product->total_sold }} sold
                                    </p>
                                </div>
                                <span class="text-sm font-bold text-green-600 shrink-0">
                                    ${{ number_format($product->total_revenue, 2) }}
                                </span>
                            </div>
                        @empty
                            <div class="px-6 py-8 text-center text-sm text-gray-400">No data yet.</div>
                        @endforelse
                    </div>
                </div>

                {{-- Top Categories --}}
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <h4 class="text-sm font-semibold text-gray-700">Top Categories</h4>
                        <a href="{{ route('categories.index') }}" class="text-xs text-blue-600 hover:underline">
                            View all
                        </a>
                    </div>
                    @php
                        $maxCatSold = $topCategories->max('total_sold') ?: 1;
                    @endphp
                    <div class="p-6 space-y-4">
                        @forelse($topCategories as $cat)
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-sm font-medium text-gray-700">{{ $cat->name }}</span>
                                    <div class="flex items-center gap-3">
                                        <span class="text-xs text-gray-400">{{ $cat->total_sold }} sold</span>
                                        <span class="text-xs font-bold text-gray-700">
                                            ${{ number_format($cat->total_revenue, 2) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-1.5">
                                    <div class="bg-blue-500 h-1.5 rounded-full"
                                        style="width: {{ ($cat->total_sold / $maxCatSold) * 100 }}%"></div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-sm text-gray-400 py-4">No data yet.</div>
                        @endforelse
                    </div>
                </div>

            </div>

            {{-- ── Reviews + Low Stock ──────────────── --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Reviews Stats --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-center justify-between mb-5">
                        <h4 class="text-sm font-semibold text-gray-700">Reviews</h4>
                        <a href="{{ route('reviews.index') }}" class="text-xs text-blue-600 hover:underline">
                            Manage
                        </a>
                    </div>

                    {{-- Average Rating --}}
                    <div class="text-center mb-5">
                        <p class="text-5xl font-bold text-yellow-400">{{ $reviewStats['avg'] ?: '—' }}</p>
                        <div class="flex justify-center gap-1 my-2">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-5 h-5 {{ $i <= round($reviewStats['avg']) ? 'text-yellow-400' : 'text-gray-200' }}"
                                    fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>
                        <p class="text-xs text-gray-400">
                            Based on {{ $reviewStats['approved'] }} approved reviews
                        </p>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg">
                            <span class="text-xs text-gray-500">Total Reviews</span>
                            <span class="text-sm font-bold text-gray-800">{{ $reviewStats['total'] }}</span>
                        </div>
                        <div class="flex items-center justify-between p-2 bg-yellow-50 rounded-lg">
                            <span class="text-xs text-yellow-700">Pending Approval</span>
                            <span class="text-sm font-bold text-yellow-700">{{ $reviewStats['pending'] }}</span>
                        </div>
                        <div class="flex items-center justify-between p-2 bg-green-50 rounded-lg">
                            <span class="text-xs text-green-700">Approved</span>
                            <span class="text-sm font-bold text-green-700">{{ $reviewStats['approved'] }}</span>
                        </div>
                    </div>

                    @if($reviewStats['pending'] > 0)
                        <a href="{{ route('reviews.index', ['status' => 'pending']) }}"
                            class="mt-4 w-full inline-flex items-center justify-center gap-2 px-4 py-2
                                bg-yellow-500 text-white text-xs font-semibold rounded-lg hover:bg-yellow-600 transition">
                            Review {{ $reviewStats['pending'] }} pending
                        </a>
                    @endif
                </div>

                {{-- Low Stock --}}
                <div class="bg-white rounded-xl shadow-sm overflow-hidden lg:col-span-2">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <h4 class="text-sm font-semibold text-gray-700">
                            Low Stock Alert
                            @if($outOfStock > 0)
                                <span class="ml-2 px-2 py-0.5 text-xs bg-red-100 text-red-600 rounded-full">
                                    {{ $outOfStock }} out of stock
                                </span>
                            @endif
                        </h4>
                        <a href="{{ route('products.index') }}" class="text-xs text-blue-600 hover:underline">
                            View all
                        </a>
                    </div>
                    <div class="divide-y divide-gray-50">
                        @forelse($lowStock as $product)
                            <div class="px-6 py-3 flex items-center gap-4 hover:bg-gray-50 transition">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-800 truncate">
                                        {{ $product->name }}
                                    </p>
                                    <p class="text-xs text-gray-400">
                                        {{ $product->category->name ?? 'No Category' }}
                                    </p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <div class="w-20 bg-gray-100 rounded-full h-1.5">
                                        <div class="{{ $product->stock <= 3 ? 'bg-red-500' : 'bg-yellow-400' }} h-1.5 rounded-full"
                                            style="width: {{ min(($product->stock / 10) * 100, 100) }}%">
                                        </div>
                                    </div>
                                    <span class="text-xs font-bold {{ $product->stock <= 3 ? 'text-red-600' : 'text-yellow-600' }}">
                                        {{ $product->stock }} left
                                    </span>
                                    <a href="{{ route('products.edit', $product->id) }}"
                                        class="text-xs text-blue-600 hover:underline whitespace-nowrap">
                                        Restock
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="px-6 py-8 text-center">
                                <svg class="w-8 h-8 text-green-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <p class="text-sm text-gray-400">All products are well stocked!</p>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>

            {{-- ── Recent Orders + Recent Users ────────── --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Recent Orders --}}
                <div class="bg-white rounded-xl shadow-sm overflow-hidden lg:col-span-2">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <h4 class="text-sm font-semibold text-gray-700">Recent Orders</h4>
                        <a href="{{ route('orders.index') }}" class="text-xs text-blue-600 hover:underline">
                            View all
                        </a>
                    </div>
                    <table class="min-w-full divide-y divide-gray-50">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($stats['recent_orders'] as $order)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-3">
                                        <a href="{{ route('orders.show', $order->id) }}"
                                            class="text-sm font-semibold text-blue-600 hover:underline">
                                            {{ $order->order_number }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-3 text-sm text-gray-700">{{ $order->name }}</td>
                                    <td class="px-6 py-3 text-sm font-semibold text-gray-800">
                                        ${{ number_format($order->total, 2) }}
                                    </td>
                                    <td class="px-6 py-3">
                                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $order->status_color }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 text-xs text-gray-400">
                                        {{ $order->created_at->diffForHumans() }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-400">
                                        No orders yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Recent Users --}}
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <h4 class="text-sm font-semibold text-gray-700">Recent Users</h4>
                        <a href="{{ route('users.index') }}" class="text-xs text-blue-600 hover:underline">
                            View all
                        </a>
                    </div>
                    <div class="divide-y divide-gray-50">
                        @forelse($recentUsers as $user)
                            <div class="px-5 py-3 flex items-center gap-3 hover:bg-gray-50 transition">
                                <div class="w-9 h-9 rounded-full bg-purple-100 text-purple-600 flex items-center
                                    justify-content-center font-bold text-sm shrink-0 flex items-center justify-center">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-800 truncate">
                                        {{ $user->name }}
                                    </p>
                                    <p class="text-xs text-gray-400 truncate">{{ $user->email }}</p>
                                </div>
                                <span class="text-xs text-gray-400 shrink-0">
                                    {{ $user->created_at->diffForHumans() }}
                                </span>
                            </div>
                        @empty
                            <div class="px-6 py-8 text-center text-sm text-gray-400">No users yet.</div>
                        @endforelse
                    </div>
                </div>

            </div>

            {{-- ── Quick Actions ────────────────────── --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h4 class="text-sm font-semibold text-gray-700 mb-4">Quick Actions</h4>
                <div class="flex flex-wrap gap-3">
                    @foreach([
                        ['route'=>'admins.create',    'label'=>'Add Admin',     'color'=>'blue'],
                        ['route'=>'categories.create','label'=>'Add Category',  'color'=>'green'],
                        ['route'=>'products.create',  'label'=>'Add Product',   'color'=>'yellow'],
                        ['route'=>'sliders.create',   'label'=>'Add Slider',    'color'=>'pink'],
                        ['route'=>'orders.index',     'label'=>'View Orders',   'color'=>'orange'],
                        ['route'=>'reviews.index',    'label'=>'Reviews',       'color'=>'purple'],
                        ['route'=>'settings.index',   'label'=>'Settings',      'color'=>'gray'],
                    ] as $action)
                        <a href="{{ route($action['route']) }}"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-{{ $action['color'] }}-500
                                text-white text-sm rounded-lg hover:bg-{{ $action['color'] }}-600 transition
                                {{ $action['color'] === 'yellow' ? 'text-gray-800' : '' }}">
                            {{ $action['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
