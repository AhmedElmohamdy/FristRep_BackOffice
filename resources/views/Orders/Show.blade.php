<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('orders.index') }}" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $order->order_number }}</h2>
                <p class="text-xs text-gray-400">{{ $order->created_at->format('M d, Y h:i A') }}</p>
            </div>
            <span class="ml-2 px-2.5 py-1 text-xs font-semibold rounded-full {{ $order->status_color }}">
                {{ ucfirst($order->status) }}
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Flash --}}
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Left Column --}}
                <div class="lg:col-span-2 space-y-6">

                    {{-- Order Items --}}
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h3 class="text-sm font-semibold text-gray-700">
                                Order Items
                                <span class="text-gray-400 font-normal">({{ $order->items->count() }})</span>
                            </h3>
                        </div>
                        <table class="min-w-full divide-y divide-gray-100">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Qty</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($order->items as $item)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            @if($item->product_image)
                                                <img src="{{ Storage::url($item->product_image) }}"
                                                    alt="{{ $item->product_name }}"
                                                    class="w-10 h-10 object-cover rounded-lg border border-gray-200 shrink-0">
                                            @else
                                                <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center shrink-0">
                                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                </div>
                                            @endif
                                            <div>
                                                <p class="text-sm font-medium text-gray-800">{{ $item->product_name }}</p>
                                                @if($item->product)
                                                    <a href="{{ route('products.show', $item->product->id) }}"
                                                        class="text-xs text-blue-500 hover:underline">
                                                        View product
                                                    </a>
                                                @else
                                                    <span class="text-xs text-gray-400">Product deleted</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">${{ number_format($item->price, 2) }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $item->quantity }}</td>
                                    <td class="px-6 py-4 text-sm font-semibold text-gray-800">${{ number_format($item->total, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        {{-- Totals --}}
                        <div class="px-6 py-4 border-t border-gray-100 space-y-2">
                            <div class="flex justify-between text-sm text-gray-600">
                                <span>Subtotal</span>
                                <span>${{ number_format($order->subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-sm text-gray-600">
                                <span>Shipping</span>
                                <span>${{ number_format($order->shipping_fee, 2) }}</span>
                            </div>
                            @if($order->discount > 0)
                                <div class="flex justify-between text-sm text-green-600">
                                    <span>Discount</span>
                                    <span>-${{ number_format($order->discount, 2) }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between text-base font-bold text-gray-800 pt-2 border-t border-gray-100">
                                <span>Total</span>
                                <span>${{ number_format($order->total, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Customer Info --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-sm font-semibold text-gray-700 mb-4">Customer Information</h3>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <p class="text-xs text-gray-400 mb-0.5">Name</p>
                                <p class="text-gray-800 font-medium">{{ $order->name }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 mb-0.5">Phone</p>
                                <p class="text-gray-800 font-medium">{{ $order->phone }}</p>
                            </div>
                            @if($order->email)
                                <div>
                                    <p class="text-xs text-gray-400 mb-0.5">Email</p>
                                    <p class="text-gray-800">{{ $order->email }}</p>
                                </div>
                            @endif
                            <div>
                                <p class="text-xs text-gray-400 mb-0.5">City</p>
                                <p class="text-gray-800">{{ $order->city }}</p>
                            </div>
                            <div class="col-span-2">
                                <p class="text-xs text-gray-400 mb-0.5">Address</p>
                                <p class="text-gray-800">{{ $order->address }}</p>
                            </div>
                            @if($order->notes)
                                <div class="col-span-2">
                                    <p class="text-xs text-gray-400 mb-0.5">Notes</p>
                                    <p class="text-gray-600 italic">{{ $order->notes }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>

                {{-- Right Column --}}
                <div class="space-y-4">

                    {{-- Update Order Status --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-sm font-semibold text-gray-700 mb-4">Order Status</h3>

                        {{-- Timeline --}}
                        <div class="space-y-2 mb-4">
                            @foreach(['pending', 'confirmed', 'processing', 'shipped', 'delivered'] as $step)
                                @php
                                    $steps   = ['pending', 'confirmed', 'processing', 'shipped', 'delivered'];
                                    $current = array_search($order->status, $steps);
                                    $index   = array_search($step, $steps);
                                    $done    = $index <= $current && $order->status !== 'cancelled';
                                @endphp
                                <div class="flex items-center gap-3">
                                    <div class="w-6 h-6 rounded-full flex items-center justify-center shrink-0
                                        {{ $done ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-400' }}">
                                        @if($done)
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                            </svg>
                                        @else
                                            <span class="text-xs">{{ $index + 1 }}</span>
                                        @endif
                                    </div>
                                    <span class="text-sm {{ $done ? 'text-gray-800 font-medium' : 'text-gray-400' }}">
                                        {{ ucfirst($step) }}
                                    </span>
                                </div>
                            @endforeach

                            @if($order->status === 'cancelled')
                                <div class="flex items-center gap-3">
                                    <div class="w-6 h-6 rounded-full bg-red-500 text-white flex items-center justify-center shrink-0">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </div>
                                    <span class="text-sm text-red-600 font-medium">Cancelled</span>
                                </div>
                            @endif
                        </div>

                        <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST">
                            @csrf
                            <select name="status"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 mb-2">
                                @foreach($statuses as $status)
                                    <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>
                                        {{ ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit"
                                class="w-full px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition">
                                Update Status
                            </button>
                        </form>
                    </div>

                    {{-- Payment Info --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-sm font-semibold text-gray-700 mb-4">Payment</h3>

                        <div class="space-y-3 mb-4 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500">Method</span>
                                <span class="font-medium text-gray-800">{{ $order->payment_method_label }}</span>
                            </div>
                            @if($order->vodafone_number)
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Vodafone #</span>
                                    <span class="font-medium text-gray-800">{{ $order->vodafone_number }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between">
                                <span class="text-gray-500">Status</span>
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $order->payment_status_color }}">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </div>
                        </div>

                        <form action="{{ route('orders.updatePaymentStatus', $order->id) }}" method="POST">
                            @csrf
                            <select name="payment_status"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 mb-2">
                                @foreach($paymentStatuses as $ps)
                                    <option value="{{ $ps }}" {{ $order->payment_status === $ps ? 'selected' : '' }}>
                                        {{ ucfirst($ps) }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit"
                                class="w-full px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition">
                                Update Payment
                            </button>
                        </form>
                    </div>

                    {{-- Meta Info --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-sm font-semibold text-gray-700 mb-3">Meta</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500">Order #</span>
                                <span class="font-mono text-xs text-gray-700">{{ $order->order_number }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Created</span>
                                <span class="text-gray-700">{{ $order->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Customer</span>
                                <span class="text-gray-700">
                                    {{ $order->user ? $order->user->name : 'Guest' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Archive --}}
                    @if(!$order->deleted_at)
                        <form action="{{ route('orders.archive', $order->id) }}" method="POST"
                            onsubmit="return confirm('Archive this order?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-red-100 text-red-700 text-sm rounded-lg hover:bg-red-200 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                </svg>
                                Archive Order
                            </button>
                        </form>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
