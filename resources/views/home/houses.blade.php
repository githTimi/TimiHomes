<x-user title="Available Houses">
    <div class="max-w-7xl mx-auto px-4 pb-8  ">
        <h1 class="text-3xl font-bold text-center mb-8  text-gray-800">Explore Available Houses</h1>

        @if($houses->count())
            <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                @foreach($houses as $house)
                    <a href="{{ route('houses.showPublic', $house->id) }}" 
                       class="block bg-white rounded-2xl shadow hover:shadow-lg overflow-hidden transition transform hover:-translate-y-1">
                        <img src="{{ asset('images/' . $house->image) }}" 
                             alt="{{ $house->title }}" 
                             class="w-full h-48 object-cover">
                        <div class="p-4">
                            <h2 class="text-lg font-semibold text-gray-900 truncate">{{ $house->title }}</h2>
                            <p class="text-gray-600 text-sm mt-1 truncate">{{ $house->location }}</p>
                            <div class="flex justify-between items-center mt-3">
                                <span class="text-blue-600 font-bold">₦{{ number_format($house->price) }}</span>
                                <span class="text-gray-500 text-xs">{{ $house->bedrooms }} Beds • {{ $house->bathrooms }} Baths</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <p class="text-center text-gray-500 mt-10">No houses available yet.</p>
        @endif
    </div>
</x-user>
