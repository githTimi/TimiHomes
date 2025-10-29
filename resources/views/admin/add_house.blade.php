<x-layout title="Add House">
    <div class="flex justify-center items-center min-h-screen bg-gray-100">
        <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-2xl">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">
                Add a New House Listing
            </h2>

            <!-- Success Message -->
            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('houses.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <!-- Title -->
                <div>
                    <label class="block text-left text-gray-700 font-medium mb-1" for="title">Title</label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" required
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring focus:ring-yellow-400 focus:outline-none">
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-left text-gray-700 font-medium mb-1" for="description">Description</label>
                    <textarea name="description" rows="3" required id="description"
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring focus:ring-yellow-400 focus:outline-none">{{ old('description') }}</textarea>
                </div>

                <!-- Price -->
                <div>
                    <label for="price" class="block text-left text-gray-700 font-medium mb-1">Price (₦)</label>
                    <input type="number" name="price" id="price" value="{{ old('price') }}" required
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring focus:ring-yellow-400 focus:outline-none"
                         >
                </div>

                <!-- Image -->
                <div>
                    <label for="image" class="block text-left text-gray-700 font-medium mb-1">Image</label>
                    <input id="image" type="file" name="image" accept="image/*" required
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring focus:ring-yellow-400 focus:outline-none">
                </div>

                <!-- Bathrooms & Bedrooms -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="bathrooms" class="block text-left text-gray-700 font-medium mb-1">Bathrooms</label>
                        <input id="bathrooms" type="number" name="bathrooms" min="0" value="{{ old('bathrooms') }}" required
                            class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring focus:ring-yellow-400 focus:outline-none">
                    </div>
                    <div>
                        <label for="bedrooms" class="block text-left text-gray-700 font-medium mb-1">Bedrooms</label>
                        <input id="bedrooms" type="number" name="bedrooms" min="0" value="{{ old('bedrooms') }}" required
                            class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring focus:ring-yellow-400 focus:outline-none">
                    </div>
                </div>

                <!-- Contact -->
                <div>
                    <label for="contact" class="block text-left text-gray-700 font-medium mb-1">Contact</label>
                    <input id="contact" type="text" name="contact" value="{{ old('contact') }}" required
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring focus:ring-yellow-400 focus:outline-none">
                </div>
                 <div>
                    <label for="location" class="block text-left text-gray-700 font-medium mb-1">Location</label>
                    <input id="location" type="text" name="location" value="{{ old('location') }}" required
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring focus:ring-yellow-400 focus:outline-none">
                </div>

                <!-- Submit -->
                <div class="pt-4">
                    <button type="submit"
                        class="w-full bg-yellow-500 text-white py-2 rounded-md font-semibold hover:bg-yellow-600 transition">
                        Add House
                    </button>
                </div>
            </form>
        </div>
    </div>
   
</x-layout>
