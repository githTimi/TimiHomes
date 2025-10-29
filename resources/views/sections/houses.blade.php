{{-- Houses Section --}}
<div id="houses" class="relative min-h-screen bg-sky-200/50 text-black pt-24 pb-16"  data-aos="fade-left">
    <!-- Header Row -->
    <div class="flex flex-col sm:flex-row justify-between items-center text-center gap-4 px-6 sm:px-12">
        <div class="text-sm sm:text-xl font-bold">
            <h2>Never miss out on your <span class="italic text-yellow-700">Dream Home</span></h2>
        </div>
         <div class="text-sm sm:text-xl font-bold  rounded-full transition duration-300 hover:bg-purple-700 bg-yellow-600 py-2 px-4">
            <a href="{{route('houses.explore')}}">  <span class="italic text-white">Explore Houses</span> </a>  
        </div>          
        <div class="text-sm sm:text-2xl font-bold">
            <h2>Buy that <span class="italic text-yellow-700">Dream Home</span> Now</h2>
        </div>
    </div>

    <!-- Houses Grid -->
    <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 px-6 sm:px-12">
        <!-- House Card 1 -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:scale-105 transition-transform duration-300">
            <img src="{{ asset('images/h1.jpg') }}" alt="House 1" class="h-48 w-full object-cover">
            <div class="p-4">
                <h3 class="font-semibold text-lg">Modern Family Home</h3>
                <p class="text-gray-600 text-sm flex items-center gap-3 flex-wrap">
                    <!-- Bed Icon -->
                    <span class="flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-yellow-700">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M2.25 18.75V9.75a2.25 2.25 0 0 1 2.25-2.25h3.75v3h7.5v-3H19.5a2.25 2.25 0 0 1 2.25 2.25v9h-1.5v-3H3.75v3H2.25z" />
                        </svg>
                        4 Beds
                    </span>
                    <!-- Bath Icon -->
                    <span class="flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-yellow-700">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M3 10.5h18M4.5 6h15A1.5 1.5 0 0 1 21 7.5V15a6 6 0 0 1-12 0V7.5A1.5 1.5 0 0 1 10.5 6h3" />
                        </svg>
                        3 Baths
                    </span>
                    • Lekki Phase 1
                </p>
            </div>
        </div>

        <!-- House Card 2 -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:scale-105 transition-transform duration-300">
            <img src="{{ asset('images/h2.jpg') }}" alt="House 2" class="h-48 w-full object-cover">
            <div class="p-4">
                <h3 class="font-semibold text-lg">Luxury Villa</h3>
                <p class="text-gray-600 text-sm flex items-center gap-3 flex-wrap">
                    <span class="flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-yellow-700">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M2.25 18.75V9.75a2.25 2.25 0 0 1 2.25-2.25h3.75v3h7.5v-3H19.5a2.25 2.25 0 0 1 2.25 2.25v9h-1.5v-3H3.75v3H2.25z" />
                        </svg>
                        5 Beds
                    </span>
                    <span class="flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-yellow-700">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M3 10.5h18M4.5 6h15A1.5 1.5 0 0 1 21 7.5V15a6 6 0 0 1-12 0V7.5A1.5 1.5 0 0 1 10.5 6h3" />
                        </svg>
                        4 Baths
                    </span>
                    • Banana Island
                </p>
            </div>
        </div>

        <!-- House Card 3 -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:scale-105 transition-transform duration-300">
            <img src="{{ asset('images/h3.jpg') }}" alt="House 3" class="h-48 w-full object-cover">
            <div class="p-4">
                <h3 class="font-semibold text-lg">Cozy Duplex</h3>
                <p class="text-gray-600 text-sm flex items-center gap-3 flex-wrap">
                    <span class="flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-yellow-700">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M2.25 18.75V9.75a2.25 2.25 0 0 1 2.25-2.25h3.75v3h7.5v-3H19.5a2.25 2.25 0 0 1 2.25 2.25v9h-1.5v-3H3.75v3H2.25z" />
                        </svg>
                        3 Beds
                    </span>
                    <span class="flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-yellow-700">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M3 10.5h18M4.5 6h15A1.5 1.5 0 0 1 21 7.5V15a6 6 0 0 1-12 0V7.5A1.5 1.5 0 0 1 10.5 6h3" />
                        </svg>
                        2 Baths
                    </span>
                    • Ikeja GRA
                </p>
            </div>
        </div>

        <!-- House Card 4 -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:scale-105 transition-transform duration-300">
            <img src="{{ asset('images/h4.jpg') }}" alt="House 4" class="h-48 w-full object-cover">
            <div class="p-4">
                <h3 class="font-semibold text-lg">Beachside Apartment</h3>
                <p class="text-gray-600 text-sm flex items-center gap-3 flex-wrap">
                    <span class="flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-yellow-700">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M2.25 18.75V9.75a2.25 2.25 0 0 1 2.25-2.25h3.75v3h7.5v-3H19.5a2.25 2.25 0 0 1 2.25 2.25v9h-1.5v-3H3.75v3H2.25z" />
                        </svg>
                        2 Beds
                    </span>
                    <span class="flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-yellow-700">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M3 10.5h18M4.5 6h15A1.5 1.5 0 0 1 21 7.5V15a6 6 0 0 1-12 0V7.5A1.5 1.5 0 0 1 10.5 6h3" />
                        </svg>
                        2 Baths
                    </span>
                    • Victoria Island
                </p>
            </div>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="mt-16 text-center px-6 sm:px-12">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-8">
            <div>
                <h3 class="text-3xl font-bold text-yellow-700">250+</h3>
                <p class="text-sm sm:text-base text-gray-700">Houses Sold</p>
            </div>
            <div>
                <h3 class="text-3xl font-bold text-yellow-700">100+</h3>
                <p class="text-sm sm:text-base text-gray-700">Happy Customers</p>
            </div>
            <div>
                <h3 class="text-3xl font-bold text-yellow-700">97%</h3>
                <p class="text-sm sm:text-base text-gray-700">Satisfaction Rate</p>
            </div>
            <div>
                <h3 class="text-3xl font-bold text-yellow-700">40+</h3>
                <p class="text-sm sm:text-base text-gray-700">Industry Certifications</p>
            </div>
        </div>
    </div>
</div>
