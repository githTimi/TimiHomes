<x-user title="{{ $house->title }}">
    <div class="max-w-5xl mx-auto px-4 py-10 space-y-8">

        {{-- ✅ Success Message (auto disappears after 4s) --}}
        @if(session('success'))
            <div 
                x-data="{ show: true }" 
                x-show="show" 
                x-transition 
                x-init="setTimeout(() => show = false, 4000)" 
                class="bg-green-100 text-green-800 px-4 py-2 rounded-md text-center">
                {{ session('success') }}
            </div>
        @endif

        {{-- 🏠 House Details --}}
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <img src="{{ asset('images/' . $house->image) }}" 
                 alt="{{ $house->title }}" 
                 class="w-full h-80 sm:h-96 object-cover">

            <div class="p-6 sm:p-8">
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-4">{{ $house->title }}</h1>

                <div class="space-y-2 text-gray-700">
                    <p><strong>📍 Location:</strong> {{ $house->location }}</p>
                    <p><strong>☎️ Contact:</strong> {{ $house->contact }}</p>
                    <p><strong>💰 Price:</strong> ₦{{ number_format($house->price) }}</p>
                    <p><strong>🛏 Bedrooms:</strong> {{ $house->bedrooms }}</p>
                    <p><strong>🛁 Bathrooms:</strong> {{ $house->bathrooms }}</p>
                </div>

                <div class="mt-4">
                    <p class="text-gray-700 leading-relaxed">{{ $house->description }}</p>
                </div>

                <div class="mt-6">
                    <a href="{{ route('houses.explore') }}" 
                       class="text-blue-600 hover:underline">← Back to Available Houses</a>
                </div>
            </div>
        </div>

        {{-- ✉️ Contact / Request Form --}}
        <div class="bg-white rounded-2xl shadow-md p-6 sm:p-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Make a Request About This House</h2>

            <form action="{{ route('houses.request', $house->id) }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-gray-700 font-medium mb-1">Full Name</label>
                    <input type="text" name="name" 
                           class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" 
                           placeholder="Your full name" required>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-1">Email Address</label>
                    <input type="email" name="email" 
                           class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" 
                           placeholder="example@email.com" required>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-1">Phone Number</label>
                    <input type="text" name="phone" 
                           class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" 
                           placeholder="e.g. 08012345678" required>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-1">Message</label>
                    <textarea name="message" rows="4" 
                              class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" 
                              placeholder="Write your request here..." required></textarea>
                </div>

                <div class="text-right">
                    <button type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg shadow">
                        Send Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-user>
