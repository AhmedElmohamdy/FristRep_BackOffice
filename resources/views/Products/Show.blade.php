<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('products.index') }}" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Product Details</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Flash Messages --}}
            @if (session('success'))
                <div
                    class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div
                    class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Left: Images --}}
                <div class="lg:col-span-1 space-y-4">

                    {{-- Main Image --}}
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                        @if ($product->primaryImage)
                            <img src="{{ $product->primaryImage->image }}" alt="{{ $product->name }}"
                                id="main-image"
                                class="w-full h-[400px] object-contain bg-gray-50 transition duration-300 hover:scale-105">
                        @else
                            <div class="w-full h-[400px] bg-gray-100 flex items-center justify-center">
                                <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        @endif
                    </div>

                    {{-- Thumbnails --}}
                    @if ($product->images->count() > 1)
                        <div class="grid grid-cols-5 gap-2">
                            @foreach ($product->images as $image)
                                <div class="relative group cursor-pointer"
                                    onclick="
                        document.getElementById('main-image').src='{{ $image->image }}';
                        document.querySelectorAll('.thumb').forEach(el => el.classList.remove('ring-2','ring-blue-400'));
                        this.querySelector('img').classList.add('ring-2','ring-blue-400');
                     ">
                                    <img src="{{ $image->image }}" alt="Thumbnail"
                                        class="thumb w-full h-20 object-contain bg-gray-50 p-1 rounded-lg border-2 transition duration-200 hover:scale-105
                         {{ $image->is_primary ? 'border-blue-500 ring-2 ring-blue-400' : 'border-gray-200 hover:border-blue-300' }}">

                                    {{-- Primary Dot --}}
                                    @if ($image->is_primary)
                                        <span class="absolute -top-1 -right-1 w-3 h-3 bg-blue-500 rounded-full"></span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Upload More Images --}}
                    <div class="bg-white rounded-xl shadow-sm p-4">
                        <p class="text-xs font-semibold text-gray-600 mb-3">
                            Add Images
                            <span class="text-gray-400 font-normal">({{ $product->images->count() }}/5)</span>
                        </p>

                        @if ($product->images->count() < 5)
                            <form action="{{ route('product.images.store', $product->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf

                                <div onclick="document.getElementById('new-images').click()"
                                    class="border-2 border-dashed border-gray-300 rounded-lg p-5 text-center cursor-pointer hover:border-blue-400 hover:bg-blue-50 transition">

                                    <svg class="w-6 h-6 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4" />
                                    </svg>

                                    <p class="text-sm text-gray-500">Click to upload</p>
                                    <p class="text-xs text-gray-400 mt-1">PNG, JPG, WEBP</p>
                                </div>

                                <input type="file" name="images[]" id="new-images" multiple
                                    accept="image/jpg,image/jpeg,image/png,image/webp" class="hidden"
                                    onchange="this.form.submit()">
                            </form>
                        @else
                            <p class="text-xs text-gray-400 text-center">
                                Maximum 5 images reached
                            </p>
                        @endif
                    </div>

                </div>

                {{-- Right: Details --}}
                <div class="lg:col-span-2 space-y-4">

                    {{-- Main Info --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h3 class="text-xl font-bold text-gray-800">{{ $product->name }}</h3>
                                <p class="text-sm text-gray-400 font-mono mt-0.5">{{ $product->slug }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                @if ($product->is_active)
                                    <span
                                        class="px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-600">Active</span>
                                @else
                                    <span
                                        class="px-2.5 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-500">Inactive</span>
                                @endif
                            </div>
                        </div>

                        {{-- Stats --}}
                        <div class="grid grid-cols-3 gap-4 mb-4">
                            <div class="bg-blue-50 rounded-lg p-3 text-center">
                                <p class="text-xs text-blue-500 font-medium">Price</p>
                                <p class="text-lg font-bold text-blue-700">${{ number_format($product->price, 2) }}</p>
                            </div>
                            <div
                                class="rounded-lg p-3 text-center
                                {{ $product->stock > 10 ? 'bg-green-50' : ($product->stock > 0 ? 'bg-yellow-50' : 'bg-red-50') }}">
                                <p
                                    class="text-xs font-medium
                                    {{ $product->stock > 10 ? 'text-green-500' : ($product->stock > 0 ? 'text-yellow-500' : 'text-red-500') }}">
                                    Stock
                                </p>
                                <p
                                    class="text-lg font-bold
                                    {{ $product->stock > 10 ? 'text-green-700' : ($product->stock > 0 ? 'text-yellow-700' : 'text-red-700') }}">
                                    {{ $product->stock }}
                                </p>
                            </div>
                            <div class="bg-purple-50 rounded-lg p-3 text-center">
                                <p class="text-xs text-purple-500 font-medium">Images</p>
                                <p class="text-lg font-bold text-purple-700">{{ $product->images->count() }}</p>
                            </div>
                        </div>

                        {{-- Category --}}
                        <div class="flex items-center gap-2 mb-4">
                            <span class="text-sm text-gray-500">Category:</span>
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-700">
                                {{ $product->category->name ?? '—' }}
                            </span>
                        </div>

                        {{-- Description --}}
                        @if ($product->description)
                            <div>
                                <p class="text-sm font-medium text-gray-700 mb-1">Description</p>
                                <p class="text-sm text-gray-500 leading-relaxed">{{ $product->description }}</p>
                            </div>
                        @else
                            <p class="text-sm text-gray-400 italic">No description provided.</p>
                        @endif
                    </div>

                    {{-- Images Management --}}
                    @if ($product->images->count() > 0)
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <p class="text-sm font-semibold text-gray-700 mb-3">Manage Images</p>
                            <div class="grid grid-cols-4 gap-3">
                                @foreach ($product->images as $image)
                                    <div class="relative group">
                                        <img src="{{ $image->image }}" alt="Product image"
                                            class="w-full h-20 object-cover rounded-lg border-2
                                                {{ $image->is_primary ? 'border-blue-500' : 'border-gray-200' }}">

                                        {{-- Primary Badge --}}
                                        @if ($image->is_primary)
                                            <span
                                                class="absolute top-1 left-1 px-1.5 py-0.5 bg-blue-600 text-white text-xs rounded-full">
                                                Primary
                                            </span>
                                        @else
                                            {{-- Set as Primary --}}
                                            <form action="{{ route('product.images.setPrimary', $image->id) }}"
                                                method="POST" class="absolute top-1 left-1 hidden group-hover:block">
                                                @csrf
                                                <button type="submit"
                                                    class="px-1.5 py-0.5 bg-white text-blue-600 text-xs rounded-full border border-blue-300 hover:bg-blue-600 hover:text-white transition whitespace-nowrap">
                                                    Set Primary
                                                </button>
                                            </form>
                                        @endif

                                        {{-- Delete Button --}}
                                        <form action="{{ route('product.images.destroy', $image->id) }}"
                                            method="POST" class="absolute top-1 right-1 hidden group-hover:block"
                                            onsubmit="return confirm('Delete this image?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="w-5 h-5 bg-red-500 text-white rounded-full text-xs flex items-center justify-center hover:bg-red-600 transition">
                                                ✕
                                            </button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Meta Info --}}
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <p class="text-sm font-semibold text-gray-700 mb-3">Meta Info</p>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500">ID</span>
                                <span class="text-gray-700 font-mono text-xs">{{ $product->id }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Created</span>
                                <span class="text-gray-700">{{ $product->created_at->format('M d, Y h:i A') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Updated</span>
                                <span class="text-gray-700">{{ $product->updated_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center gap-3">
                        <a href="{{ route('products.edit', $product->id) }}"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-yellow-500 text-white text-sm rounded-lg hover:bg-yellow-600 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Edit Product
                        </a>

                        <form action="{{ route('products.archive', $product->id) }}" method="POST"
                            onsubmit="return confirm('Archive this product?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-red-100 text-red-700 text-sm rounded-lg hover:bg-red-200 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                </svg>
                                Archive
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
