<x-layout title="Edit House">
    <div class="flex justify-center items-center min-h-screen bg-gray-100">
        <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-2xl">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">
                Edit House Listing
            </h2>

            <!-- Success Message -->
            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-3 rounded mb-4 text-center">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('houses.update', $house->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <!-- Title -->
                <div>
                    <label for="title" class="block text-left text-gray-700 font-medium mb-1">Title</label>
                    <input id="title" type="text" name="title" value="{{ old('title', $house->title) }}" required
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring focus:ring-yellow-400 focus:outline-none">
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-left text-gray-700 font-medium mb-1">Description</label>
                    <textarea id="description" name="description" rows="3" required
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring focus:ring-yellow-400 focus:outline-none">{{ old('description', $house->description) }}</textarea>
                </div>

                <!-- Price -->
                <div>
                    <label for="price" class="block text-left text-gray-700 font-medium mb-1">Price (₦)</label>
                    <input id="price" type="number" name="price" value="{{ old('price', $house->price) }}" required
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring focus:ring-yellow-400 focus:outline-none">
                </div>

                <!-- Existing Image Preview -->
                <div>
                    <label class="block text-left text-gray-700 font-medium mb-1">Current Image</label>
                    <div class="flex justify-center">
                        <img src="{{ asset('images/' . $house->image) }}" 
                             alt="House Image" 
                             class="w-40 h-40 object-cover rounded-lg border border-gray-200 shadow-sm">
                    </div>
                </div>

                <!-- Upload New Image -->
                <div>
                    <label for="image" class="block text-left text-gray-700 font-medium mb-1">Change Image (optional)</label>
                    <input id="image" type="file" name="image" accept="image/*"
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring focus:ring-yellow-400 focus:outline-none">
                    <p class="text-sm text-gray-500 mt-1">Leave empty if you don’t want to change the image.</p>
                </div>

                <!-- Bathrooms & Bedrooms -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="bathrooms" class="block text-left text-gray-700 font-medium mb-1">Bathrooms</label>
                        <input id="bathrooms" type="number" name="bathrooms" min="0" value="{{ old('bathrooms', $house->bathrooms) }}" required
                            class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring focus:ring-yellow-400 focus:outline-none">
                    </div>
                    <div>
                        <label for="bedrooms" class="block text-left text-gray-700 font-medium mb-1">Bedrooms</label>
                        <input id="bedrooms" type="number" name="bedrooms" min="0" value="{{ old('bedrooms', $house->bedrooms) }}" required
                            class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring focus:ring-yellow-400 focus:outline-none">
                    </div>
                </div>

                <!-- Contact -->
                <div>
                    <label for="contact" class="block text-left text-gray-700 font-medium mb-1">Contact</label>
                    <input id="contact" type="text" name="contact" value="{{ old('contact', $house->contact) }}" required
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring focus:ring-yellow-400 focus:outline-none">
                </div>

                <!-- Location -->
                <div>
                    <label for="location" class="block text-left text-gray-700 font-medium mb-1">Location</label>
                    <input id="location" type="text" name="location" value="{{ old('location', $house->location) }}" required
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring focus:ring-yellow-400 focus:outline-none">
                </div>

                <!-- Submit -->
                <div class="pt-4 flex flex-col sm:flex-row justify-between gap-3">
                    <a href="{{ route('house') }}" 
                       class="w-full sm:w-auto text-center bg-gray-200 text-gray-800 py-2 rounded-md font-semibold hover:bg-gray-300 transition">
                        Cancel
                    </a>
                    <button type="submit"
                        class="w-full sm:w-auto bg-yellow-500 text-white py-2 rounded-md font-semibold hover:bg-yellow-600 transition">
                        Update House
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layout>
