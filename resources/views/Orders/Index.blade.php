<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Orders</h2>
            <div class="flex items-center gap-2 text-sm text-gray-500">
                Total: <span class="font-semibold text-gray-800">{{ $orders->total() }}</span> orders
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            {{-- Filters --}}
            <div class="bg-white rounded-xl shadow-sm p-4 space-y-3">
                <form method="GET" action="{{ route('orders.index') }}" class="flex flex-wrap gap-2 items-center">
                    @if(request('Archived'))
                        <input type="hidden" name="Archived" value="true">
                    @endif

                    {{-- Search --}}
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Search by order#, name, phone..."
                        class="w-full sm:w-64 border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">

                    {{-- Status --}}
                    <select name="status"
                        class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">All Statuses</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>

                    {{-- Payment Status --}}
                    <select name="payment_status"
                        class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">All Payment Statuses</option>
                        @foreach($paymentStatuses as $ps)
                            <option value="{{ $ps }}" {{ request('payment_status') == $ps ? 'selected' : '' }}>
                                {{ ucfirst($ps) }}
                            </option>
                        @endforeach
                    </select>

                    {{-- Payment Method --}}
                    <select name="payment_method"
                        class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">All Methods</option>
                        <option value="cash_on_delivery" {{ request('payment_method') == 'cash_on_delivery' ? 'selected' : '' }}>
                            Cash on Delivery
                        </option>
                        <option value="vodafone_cash" {{ request('payment_method') == 'vodafone_cash' ? 'selected' : '' }}>
                            Vodafone Cash
                        </option>
                    </select>

                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition">
                        Filter
                    </button>

                    @if(request('search') || request('status') || request('payment_status') || request('payment_method'))
                        <a href="{{ route('orders.index', request('Archived') ? ['Archived' => 'true'] : []) }}"
                            class="px-4 py-2 bg-gray-100 text-gray-500 text-sm rounded-lg hover:bg-gray-200 transition">
                            Clear
                        </a>
                    @endif

                    {{-- Archive Toggle --}}
                    <div class="ml-auto">
                        @if(request('Archived') == 'true')
                            <a href="{{ route('orders.index', request()->except('Archived')) }}"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-green-100 text-green-700 text-sm rounded-lg hover:bg-green-200 transition">
                                Show Active
                            </a>
                        @else
                            <a href="{{ route('orders.index', array_merge(request()->all(), ['Archived' => 'true'])) }}"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                </svg>
                                Archived
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Table --}}
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">

                @if(request('Archived') == 'true')
                    <div class="px-6 py-3 bg-yellow-50 border-b border-yellow-100 text-yellow-700 text-sm font-medium">
                        Showing archived orders
                    </div>
                @endif

                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse($orders as $order)
                        <tr class="hover:bg-gray-50 transition">

                            {{-- Order Number --}}
                            <td class="px-6 py-4">
                                <a href="{{ route('orders.show', $order->id) }}"
                                    class="text-sm font-semibold text-blue-600 hover:underline">
                                    {{ $order->order_number }}
                                </a>
                                <p class="text-xs text-gray-400 mt-0.5">{{ $order->items->count() }} item(s)</p>
                            </td>

                            {{-- Customer --}}
                            <td class="px-6 py-4">
                                <p class="text-sm font-medium text-gray-800">{{ $order->name }}</p>
                                <p class="text-xs text-gray-400">{{ $order->phone }}</p>
                                @if($order->email)
                                    <p class="text-xs text-gray-400">{{ $order->email }}</p>
                                @endif
                            </td>

                            {{-- Payment --}}
                            <td class="px-6 py-4 space-y-1">
                                <span class="block px-2.5 py-1 text-xs font-semibold rounded-full w-fit {{ $order->payment_status_color }}">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                                <span class="block text-xs text-gray-500">{{ $order->payment_method_label }}</span>
                            </td>

                            {{-- Total --}}
                            <td class="px-6 py-4 text-sm font-bold text-gray-800">
                                ${{ number_format($order->total, 2) }}
                            </td>

                            {{-- Status --}}
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $order->status_color }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>

                            {{-- Date --}}
                            <td class="px-6 py-4 text-xs text-gray-400">
                                {{ $order->created_at->format('M d, Y') }}
                                <p>{{ $order->created_at->format('h:i A') }}</p>
                            </td>

                            {{-- Actions --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    @if($order->deleted_at)
                                        <form action="{{ route('orders.restore', $order->id) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="px-3 py-1 text-xs bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition">
                                                Restore
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('orders.show', $order->id) }}"
                                            class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition">
                                            Details
                                        </a>
                                        <form action="{{ route('orders.archive', $order->id) }}" method="POST"
                                            onsubmit="return confirm('Archive this order?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-1 text-xs bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition">
                                                Archive
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center gap-2 text-gray-400">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                    <p class="text-sm">No orders found.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- Pagination --}}
                @if($orders->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100">
                        {{ $orders->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
