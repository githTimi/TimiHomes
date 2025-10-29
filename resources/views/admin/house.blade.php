<x-layout title="Houses">
    <div class="bg-white p-6 sm:p-8 rounded shadow-md w-full max-w-6xl mx-auto">

        {{-- ✅ Responsive Welcome Header --}}
        <div class="flex flex-col sm:flex-row justify-between items-center mb-6 text-center sm:text-left gap-4">
            <h2 class="text-xl sm:text-2xl font-bold">
                Welcome to <span class="text-blue-600">TimiHomes</span>, {{ Auth::user()->name }}
            </h2>

            <a href="{{ route('houses.create') }}" 
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition text-sm sm:text-base">
               + Add House
            </a>
        </div>

        {{-- ✅ Success message (auto-hide after 3s) --}}
        @if(session('success'))
            <div id="success-alert" 
                 class="bg-green-100 text-green-800 p-3 rounded mb-4 text-center sm:text-left transition-opacity duration-500">
                {{ session('success') }}
            </div>
            <script>
                setTimeout(() => {
                    const alert = document.getElementById('success-alert');
                    if (alert) {
                        alert.style.opacity = '0';
                        setTimeout(() => alert.remove(), 500);
                    }
                }, 3000);
            </script>
        @endif

        {{-- ✅ Responsive table on large screens, card layout on small screens --}}
        <div class="overflow-x-auto rounded-lg shadow border border-gray-200">
            <table class="min-w-full hidden md:table text-sm md:text-base">
                <thead>
                    <tr class="bg-gray-100 text-left">
                        <th class="p-3 border-b">Image</th>
                        <th class="p-3 border-b">Title</th>
                        <th class="p-3 border-b">Price</th>
                        <th class="p-3 border-b">Location</th>
                        <th class="p-3 border-b text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($houses as $house)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="p-3 border-b">
                                <img src="{{ asset('images/' .$house->image) }}" alt="House Image"
                                     class="w-16 h-16 object-cover rounded-lg">
                            </td>
                            <td class="p-3 border-b font-medium">{{ $house->title }}</td>
                            <td class="p-3 border-b text-gray-700">₦{{ number_format($house->price, 2) }}</td>
                            <td class="p-3 border-b text-gray-600">{{ $house->location }}</td>
                            <td class="p-3 border-b text-center">
                                <div class="flex flex-wrap gap-3 justify-center">
                                    <a href="{{ route('houses.edit', $house->id) }}" 
                                       class="text-blue-500 hover:underline">Edit</a>
                                    <form action="{{ route('houses.destroy', $house->id) }}" method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this house?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:underline">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center p-4 text-gray-500">
                                No houses listed yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- ✅ Mobile card layout --}}
            <div class="grid gap-4 md:hidden p-4">
                @forelse ($houses as $house)
                    <div class="border border-gray-200 rounded-lg p-4 shadow-sm">
                        <div class="flex items-center gap-3 mb-3">
                            <img src="{{ asset('images/' .$house->image) }}" 
                                 alt="House Image"
                                 class="w-20 h-20 object-cover rounded-lg flex-shrink-0">
                            <div>
                                <h3 class="font-semibold text-lg">{{ $house->title }}</h3>
                                <p class="text-gray-600 text-sm">{{ $house->location }}</p>
                            </div>
                        </div>
                        <p class="text-gray-700 font-medium mb-2">
                            Price: ₦{{ number_format($house->price, 2) }}
                        </p>
                        <div class="flex justify-between items-center mt-3">
                            <a href="{{ route('houses.edit', $house->id) }}" 
                               class="text-blue-500 text-sm hover:underline">Edit</a>
                            <form action="{{ route('houses.destroy', $house->id) }}" method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this house?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 text-sm hover:underline">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-gray-500">
                        No houses listed yet.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-layout>
