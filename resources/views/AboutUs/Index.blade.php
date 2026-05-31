<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">About Us</h2>
            <div class="flex items-center gap-2">
                @if(request('Archived') == 'true')
                    <a href="{{ route('about.index') }}"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-green-100 text-green-700 text-sm rounded-lg hover:bg-green-200 transition">
                        Show Active
                    </a>
                @else
                    <a href="{{ route('about.index', ['Archived' => 'true']) }}"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200 transition">
                        Show Archived
                    </a>
                @endif
                <a href="{{ route('about.create') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add About Us
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if(request('Archived') == 'true')
                <div class="px-4 py-2 bg-yellow-50 border border-yellow-100 text-yellow-700 text-sm font-medium rounded-lg">
                    Showing archived records
                </div>
            @endif

            {{-- Table --}}
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Image</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Since</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Video</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse($aboutUs as $about)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm text-gray-400">{{ $loop->iteration }}</td>

                            {{-- Image --}}
                            <td class="px-6 py-4">
                                @if($about->image)
                                    <img src=" @mediaUrl($about->image) "
                                        alt="{{ $about->title }}"
                                        class="w-16 h-12 object-cover rounded-lg border border-gray-200">
                                @else
                                    <div class="w-16 h-12 rounded-lg bg-gray-100 flex items-center justify-center">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                @endif
                            </td>

                            {{-- Title --}}
                            <td class="px-6 py-4">
                                <p class="text-sm font-medium text-gray-800">{{ $about->title }}</p>
                                <p class="text-xs text-gray-400 truncate max-w-xs">
                                    {{ Str::limit($about->description, 60) }}
                                </p>
                            </td>

                            {{-- Since --}}
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $about->since_year ?? '—' }}
                            </td>

                            {{-- Video --}}
                            <td class="px-6 py-4">
                                @if($about->video_url)
                                    <a href="{{ $about->video_url }}" target="_blank"
                                        class="text-xs text-blue-600 hover:underline flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        Watch
                                    </a>
                                @else
                                    <span class="text-gray-400 text-sm">—</span>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td class="px-6 py-4">
                                @if($about->deleted_at)
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-600">Archived</span>
                                @elseif($about->is_active)
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-600">Active</span>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-500">Inactive</span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    @if($about->deleted_at)
                                        <form action="{{ route('about.restore', $about->id) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="px-3 py-1 text-xs bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition">
                                                Restore
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('about.edit', $about->id) }}"
                                            class="px-3 py-1 text-xs bg-yellow-100 text-yellow-700 rounded-lg hover:bg-yellow-200 transition">
                                            Edit
                                        </a>
                                        <form action="{{ route('about.archive', $about->id) }}" method="POST"
                                            onsubmit="return confirm('Archive this record?')">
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
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <p class="text-sm">No records found.</p>
                                    <a href="{{ route('about.create') }}"
                                        class="text-blue-600 text-sm hover:underline">Create one now</a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                @if($aboutUs->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100">
                        {{ $aboutUs->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
