<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Categories</h2>
            <a href="{{ route('categories.create') }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add Category
            </a>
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
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            {{-- Filters --}}
            <div class="bg-white rounded-xl shadow-sm p-4 flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between">
                <form method="GET" action="{{ route('categories.index') }}" class="flex gap-2 w-full sm:w-auto">
                    @if(request('Archived'))
                        <input type="hidden" name="Archived" value="true">
                    @endif
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Search categories..."
                        class="w-full sm:w-72 border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button type="submit"
                        class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200 transition">
                        Search
                    </button>
                    @if(request('search'))
                        <a href="{{ route('categories.index', request('Archived') ? ['Archived' => 'true'] : []) }}"
                            class="px-4 py-2 bg-gray-100 text-gray-500 text-sm rounded-lg hover:bg-gray-200 transition">
                            Clear
                        </a>
                    @endif
                </form>

                @if(request('Archived') == 'true')
                    <a href="{{ route('categories.index', request('search') ? ['search' => request('search')] : []) }}"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-green-100 text-green-700 text-sm rounded-lg hover:bg-green-200 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Show Active
                    </a>
                @else
                    <a href="{{ route('categories.index', array_merge(request()->only('search'), ['Archived' => 'true'])) }}"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                        </svg>
                        Show Archived
                    </a>
                @endif
            </div>

            {{-- Table --}}
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">

                @if(request('Archived') == 'true')
                    <div class="px-6 py-3 bg-yellow-50 border-b border-yellow-100 text-yellow-700 text-sm font-medium">
                        Showing archived categories
                    </div>
                @endif

                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Slug</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse($categories as $category)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm text-gray-400">{{ $loop->iteration }}</td>

                            {{-- Image --}}
                            <td class="px-6 py-4">
                                @if($category->image)
                                    <img src=" @mediaUrl($category->image) "
                                        alt="{{ $category->name }}"
                                        class="w-12 h-12 object-cover rounded-lg border border-gray-200" >
                                @else
                                    <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                @endif
                            </td>

                            {{-- Name --}}
                            <td class="px-6 py-4">
                                <p class="text-sm font-medium text-gray-800">{{ $category->name }}</p>
                                @if($category->description)
                                    <p class="text-xs text-gray-400 mt-0.5 truncate max-w-xs">{{ $category->description }}</p>
                                @endif
                            </td>

                            {{-- Slug --}}
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs bg-gray-100 text-gray-600 rounded font-mono">
                                    {{ $category->slug }}
                                </span>
                            </td>

                            {{-- Status --}}
                            <td class="px-6 py-4">
                                @if($category->deleted_at)
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-600">Archived</span>
                                @elseif($category->is_active)
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-600">Active</span>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-500">Inactive</span>
                                @endif
                            </td>

                            {{-- Created --}}
                            <td class="px-6 py-4 text-sm text-gray-400">{{ $category->created_at->diffForHumans() }}</td>

                            {{-- Actions --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    @if($category->deleted_at)
                                        <form action="{{ route('categories.restore', $category->id) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="px-3 py-1 text-xs bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition">
                                                Restore
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('categories.edit', $category->id) }}"
                                            class="px-3 py-1 text-xs bg-yellow-100 text-yellow-700 rounded-lg hover:bg-yellow-200 transition">
                                            Edit
                                        </a>
                                        <form action="{{ route('categories.archive', $category->id) }}" method="POST"
                                            onsubmit="return confirm('Archive this category?')">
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
                                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                    </svg>
                                    <p class="text-sm">No categories found.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- Pagination --}}
                @if($categories->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100">
                        {{ $categories->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
