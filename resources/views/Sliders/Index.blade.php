<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Sliders</h2>
            <a href="{{ route('sliders.create') }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add Slider
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

            {{-- Flash --}}
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            {{-- Archive Toggle --}}
            <div class="flex justify-end">
                @if(request('Archived') == 'true')
                    <a href="{{ route('sliders.index') }}"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-green-100 text-green-700 text-sm rounded-lg hover:bg-green-200 transition">
                        Show Active
                    </a>
                @else
                    <a href="{{ route('sliders.index', ['Archived' => 'true']) }}"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200 transition">
                        Show Archived
                    </a>
                @endif
            </div>

            {{-- Table --}}
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">

                @if(request('Archived') == 'true')
                    <div class="px-6 py-3 bg-yellow-50 border-b border-yellow-100 text-yellow-700 text-sm font-medium">
                        Showing archived sliders
                    </div>
                @endif

                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Image</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subtitle</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Button</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse($sliders as $slider)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm text-gray-400">{{ $loop->iteration }}</td>

                            {{-- Image --}}
                            <td class="px-6 py-4">
                                <img src=" @mediaUrl($slider->image) "
                                    alt="{{ $slider->title }}"
                                    class="w-24 h-14 object-cover rounded-lg border border-gray-200">
                            </td>

                            {{-- Title --}}
                            <td class="px-6 py-4">
                                <p class="text-sm font-medium text-gray-800">{{ $slider->title ?? '—' }}</p>
                            </td>

                            {{-- Subtitle --}}
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-500 truncate max-w-xs">{{ $slider->subtitle ?? '—' }}</p>
                            </td>

                            {{-- Button --}}
                            <td class="px-6 py-4">
                                @if($slider->button_text)
                                    <span class="px-2.5 py-1 text-xs bg-blue-100 text-blue-700 rounded-full">
                                        {{ $slider->button_text }}
                                    </span>
                                @else
                                    <span class="text-gray-400 text-sm">—</span>
                                @endif
                            </td>

                            {{-- Order --}}
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $slider->sort_order }}</td>

                            {{-- Status --}}
                            <td class="px-6 py-4">
                                @if($slider->deleted_at)
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-600">Archived</span>
                                @elseif($slider->is_active)
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-600">Active</span>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-500">Inactive</span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    @if($slider->deleted_at)
                                        <form action="{{ route('sliders.restore', $slider->id) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="px-3 py-1 text-xs bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition">
                                                Restore
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('sliders.edit', $slider->id) }}"
                                            class="px-3 py-1 text-xs bg-yellow-100 text-yellow-700 rounded-lg hover:bg-yellow-200 transition">
                                            Edit
                                        </a>
                                        <form action="{{ route('sliders.archive', $slider->id) }}" method="POST"
                                            onsubmit="return confirm('Archive this slider?')">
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
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center gap-2 text-gray-400">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <p class="text-sm">No sliders found.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                @if($sliders->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100">
                        {{ $sliders->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
