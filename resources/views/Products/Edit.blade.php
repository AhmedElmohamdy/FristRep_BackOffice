<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('products.index') }}" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Product</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">

            {{-- Info Card --}}
            <div class="bg-white rounded-xl shadow-sm p-4 flex items-center gap-4">
                @if($product->primaryImage)
                    <img src=" @mediaUrl($product->primaryImage->image) "
                        alt="{{ $product->name }}"
                        class="w-12 h-12 object-cover rounded-lg border border-gray-200 shrink-0">
                @else
                    <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                @endif
                <div>
                    <p class="text-sm font-semibold text-gray-800">{{ $product->name }}</p>
                    <p class="text-xs text-gray-500 font-mono">{{ $product->slug }}</p>
                </div>
                <div class="ms-auto flex items-center gap-2">
                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-600">
                        {{ $product->category->name ?? '—' }}
                    </span>
                    @if($product->is_active)
                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-600">Active</span>
                    @else
                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-500">Inactive</span>
                    @endif
                </div>
            </div>

            {{-- Form --}}
            <div class="bg-white rounded-xl shadow-sm p-6">

                @if($errors->any())
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('products.update', $product->id) }}" method="POST"
                    enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')

                    {{-- Name --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}"
                            class="w-full border @error('name') border-red-400 bg-red-50 @else border-gray-300 @enderror rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('name')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Category --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Category <span class="text-red-500">*</span>
                        </label>
                        <select name="category_id"
                            class="w-full border @error('category_id') border-red-400 bg-red-50 @else border-gray-300 @enderror rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Select a category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Description
                            <span class="text-gray-400 font-normal text-xs">(optional)</span>
                        </label>
                        <textarea name="description" rows="4"
                            class="w-full border @error('description') border-red-400 bg-red-50 @else border-gray-300 @enderror rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Price & Stock --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Price <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-2 text-sm text-gray-400">$</span>
                                <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0"
                                    class="w-full border @error('price') border-red-400 bg-red-50 @else border-gray-300 @enderror rounded-lg pl-7 pr-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            @error('price')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Stock <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0"
                                class="w-full border @error('stock') border-red-400 bg-red-50 @else border-gray-300 @enderror rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @error('stock')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Current Images --}}
                    @if($product->images->count() > 0)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Current Images
                            </label>
                            <div class="grid grid-cols-5 gap-2">
                                @foreach($product->images as $image)
                                    <div class="relative group">
                                        <img src=" @mediaUrl($image->image) " alt="Product image"
                                            class="w-full h-20 object-cover rounded-lg border border-gray-200">

                                        {{-- Primary Badge --}}
                                        @if(  $image->is_primary)
                                            <span class="absolute top-1 left-1 px-1.5 py-0.5 bg-blue-600 text-white text-xs rounded-full">
                                                Primary
                                            </span>
                                        @else
                                            {{-- Set as Primary --}}
                                            <form action="{{ route('product.images.setPrimary', $image->id) }}" method="POST"
                                                class="absolute top-1 left-1 hidden group-hover:block">
                                                @csrf
                                                <button type="submit"
                                                    class="px-1.5 py-0.5 bg-white/80 text-blue-600 text-xs rounded-full border border-blue-300 hover:bg-blue-600 hover:text-white transition">
                                                    Set Primary
                                                </button>
                                            </form>
                                        @endif

                                        {{-- Delete Checkbox --}}
                                        <label class="absolute top-1 right-1 cursor-pointer">
                                            <input type="checkbox" name="delete_images[]" value="@mediaUrl($image->image) "
                                                class="hidden peer">
                                            <span class="w-5 h-5 bg-white/80 border border-gray-300 rounded flex items-center justify-center text-xs peer-checked:bg-red-500 peer-checked:border-red-500 peer-checked:text-white">
                                                ✕
                                            </span>
                                        </label>

                                        {{-- Delete overlay --}}
                                        <div class="absolute inset-0 bg-red-500/20 rounded-lg hidden peer-checked:block pointer-events-none"></div>
                                    </div>
                                @endforeach
                            </div>
                            <p class="text-xs text-gray-400 mt-1">Click ✕ on an image to mark it for deletion</p>
                        </div>
                    @endif

                    {{-- Add New Images --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Add New Images
                            <span class="text-gray-400 font-normal text-xs">(max 5 total, 2MB each)</span>
                        </label>

                        <div id="drop-zone"
                            class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center cursor-pointer hover:border-blue-400 hover:bg-blue-50 transition"
                            onclick="document.getElementById('images').click()">
                            <svg class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <p class="text-sm text-gray-500">Click to upload or drag & drop</p>
                            <p class="text-xs text-gray-400 mt-1">JPG, PNG, WEBP up to 2MB</p>
                        </div>

                        <input type="file" name="images[]" id="images"
                            accept="image/jpg,image/jpeg,image/png,image/webp"
                            multiple class="hidden">

                        <div id="image-preview-container" class="hidden mt-3 grid grid-cols-5 gap-2"></div>

                        @error('images')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Is Active --}}
                    <div class="flex items-center gap-3">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" id="is_active" value="1"
                            {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <label for="is_active" class="text-sm font-medium text-gray-700">
                            Active
                            <span class="text-gray-400 font-normal text-xs">(visible to customers)</span>
                        </label>
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center justify-end gap-3 pt-2 border-t border-gray-100">
                        <a href="{{ route('products.index') }}"
                            class="px-4 py-2 text-sm text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                            Cancel
                        </a>
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-4 py-2 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Update Product
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <script>
        const input       = document.getElementById('images');
        const dropZone    = document.getElementById('drop-zone');
        const container   = document.getElementById('image-preview-container');
        let selectedFiles = [];

        input.addEventListener('change', function () {
            handleFiles(Array.from(this.files));
        });

        dropZone.addEventListener('dragover', e => {
            e.preventDefault();
            dropZone.classList.add('border-blue-400', 'bg-blue-50');
        });
        dropZone.addEventListener('dragleave', () => {
            dropZone.classList.remove('border-blue-400', 'bg-blue-50');
        });
        dropZone.addEventListener('drop', e => {
            e.preventDefault();
            dropZone.classList.remove('border-blue-400', 'bg-blue-50');
            handleFiles(Array.from(e.dataTransfer.files));
        });

        function handleFiles(files) {
            files.forEach(file => {
                if (selectedFiles.length >= 5) return;
                if (!file.type.startsWith('image/')) return;
                selectedFiles.push(file);
            });
            renderPreviews();
            syncInput();
        }

        function renderPreviews() {
            container.innerHTML = '';
            if (selectedFiles.length === 0) {
                container.classList.add('hidden');
                return;
            }
            container.classList.remove('hidden');
            selectedFiles.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = e => {
                    const div = document.createElement('div');
                    div.className = 'relative group';
                    div.innerHTML = `
                        <img src="${e.target.result}" class="w-full h-20 object-cover rounded-lg border border-gray-200">
                        <button type="button" onclick="removeFile(${index})"
                            class="absolute top-1 right-1 w-5 h-5 bg-red-500 text-white rounded-full text-xs hidden group-hover:flex items-center justify-center">
                            ✕
                        </button>
                        <p class="text-xs text-gray-400 truncate mt-1">${file.name}</p>
                    `;
                    container.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        }

        function removeFile(index) {
            selectedFiles.splice(index, 1);
            renderPreviews();
            syncInput();
        }

        function syncInput() {
            const dt = new DataTransfer();
            selectedFiles.forEach(f => dt.items.add(f));
            input.files = dt.files;
        }
    </script>
</x-app-layout>
