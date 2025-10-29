{{-- Reviews Section --}}
<div id="reviews" class="relative bg-sky-100/50 text-gray-800 py-24 overflow-hidden" data-aos="slide-up">
    <!-- Header -->
    <div class="text-center mb-12 px-6 sm:px-12">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-yellow-700 mb-4">What Our Clients Say</h2>
        <p class="text-gray-600 max-w-2xl mx-auto text-sm sm:text-base">
            Hear from some of our satisfied clients who found their dream homes through us.
        </p>
    </div>

    <!-- Auto-Scrolling Reviews Wrapper -->
    <div class="relative w-full overflow-x-hidden">
        <div
            class="flex animate-scroll space-x-6 px-6 sm:px-12"
            style="animation: scroll 40s linear infinite;"
        >
            <!-- Review 1 -->
            <div class="min-w-[300px] sm:min-w-[350px] bg-white rounded-2xl shadow-lg p-6 flex flex-col items-center text-center">
                <img src="{{ asset('images/p1.jpg') }}" alt="Reviewer 1" class="w-20 h-20 rounded-full object-cover mb-4">
                <h3 class="font-semibold text-lg">Sarah Johnson</h3>
                <p class="text-gray-600 text-sm mt-2">“They helped me find my dream apartment in Lekki! Excellent service and friendly staff.”</p>
                <div class="mt-3 flex text-yellow-500">
                    @for ($i = 0; $i < 5; $i++)
                        <!-- Star Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                            <path fill-rule="evenodd" d="M12 2.25c.38 0 .73.21.9.55l2.28 4.62 5.1.74c.38.06.68.33.8.7a1 1 0 01-.29 1.04l-3.7 3.6.88 5.1a1 1 0 01-1.45 1.05L12 17.77l-4.58 2.41a1 1 0 01-1.45-1.05l.88-5.1-3.7-3.6a1 1 0 01-.29-1.04c.12-.37.42-.64.8-.7l5.1-.74 2.28-4.62c.17-.34.52-.55.9-.55z" clip-rule="evenodd"/>
                        </svg>
                    @endfor
                </div>
            </div>

            <!-- Review 2 -->
            <div class="min-w-[300px] sm:min-w-[350px] bg-white rounded-2xl shadow-lg p-6 flex flex-col items-center text-center">
                <img src="{{ asset('images/p2.jpg') }}" alt="Reviewer 2" class="w-20 h-20 rounded-full object-cover mb-4">
                <h3 class="font-semibold text-lg">David Okoro</h3>
                <p class="text-gray-600 text-sm mt-2">“Professional and reliable. They made the process of buying a home completely stress-free.”</p>
                <div class="mt-3 flex text-yellow-500">
                    @for ($i = 0; $i < 5; $i++)
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                            <path fill-rule="evenodd" d="M12 2.25c.38 0 .73.21.9.55l2.28 4.62 5.1.74c.38.06.68.33.8.7a1 1 0 01-.29 1.04l-3.7 3.6.88 5.1a1 1 0 01-1.45 1.05L12 17.77l-4.58 2.41a1 1 0 01-1.45-1.05l.88-5.1-3.7-3.6a1 1 0 01-.29-1.04c.12-.37.42-.64.8-.7l5.1-.74 2.28-4.62c.17-.34.52-.55.9-.55z" clip-rule="evenodd"/>
                        </svg>
                    @endfor
                </div>
            </div>

            <!-- Review 3 -->
            <div class="min-w-[300px] sm:min-w-[350px] bg-white rounded-2xl shadow-lg p-6 flex flex-col items-center text-center">
                <img src="{{ asset('images/p3.jpg') }}" alt="Reviewer 3" class="w-20 h-20 rounded-full object-cover mb-4">
                <h3 class="font-semibold text-lg">Amina Yusuf</h3>
                <p class="text-gray-600 text-sm mt-2">“They helped me find tenants for my property within days. Highly recommended!”</p>
                <div class="mt-3 flex text-yellow-500">
                    @for ($i = 0; $i < 5; $i++)
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                            <path fill-rule="evenodd" d="M12 2.25c.38 0 .73.21.9.55l2.28 4.62 5.1.74c.38.06.68.33.8.7a1 1 0 01-.29 1.04l-3.7 3.6.88 5.1a1 1 0 01-1.45 1.05L12 17.77l-4.58 2.41a1 1 0 01-1.45-1.05l.88-5.1-3.7-3.6a1 1 0 01-.29-1.04c.12-.37.42-.64.8-.7l5.1-.74 2.28-4.62c.17-.34.52-.55.9-.55z" clip-rule="evenodd"/>
                        </svg>
                    @endfor
                </div>
            </div>

            <!-- Review 4 -->
            <div class="min-w-[300px] sm:min-w-[350px] bg-white rounded-2xl shadow-lg p-6 flex flex-col items-center text-center">
                <img src="{{ asset('images/p4.jpg') }}" alt="Reviewer 4" class="w-20 h-20 rounded-full object-cover mb-4">
                <h3 class="font-semibold text-lg">John Peters</h3>
                <p class="text-gray-600 text-sm mt-2">“The best real estate agency I’ve worked with. Honest, responsive, and very efficient.”</p>
                <div class="mt-3 flex text-yellow-500">
                    @for ($i = 0; $i < 5; $i++)
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                            <path fill-rule="evenodd" d="M12 2.25c.38 0 .73.21.9.55l2.28 4.62 5.1.74c.38.06.68.33.8.7a1 1 0 01-.29 1.04l-3.7 3.6.88 5.1a1 1 0 01-1.45 1.05L12 17.77l-4.58 2.41a1 1 0 01-1.45-1.05l.88-5.1-3.7-3.6a1 1 0 01-.29-1.04c.12-.37.42-.64.8-.7l5.1-.74 2.28-4.62c.17-.34.52-.55.9-.55z" clip-rule="evenodd"/>
                        </svg>
                    @endfor
                </div>
            </div>

            <!-- Review 5 -->
            <div class="min-w-[300px] sm:min-w-[350px] bg-white rounded-2xl shadow-lg p-6 flex flex-col items-center text-center">
                <img src="{{ asset('images/p5.jpg') }}" alt="Reviewer 5" class="w-20 h-20 rounded-full object-cover mb-4">
                <h3 class="font-semibold text-lg">Chinedu Mark</h3>
                <p class="text-gray-600 text-sm mt-2">“Smooth process from start to finish. I couldn’t have asked for a better experience.”</p>
                <div class="mt-3 flex text-yellow-500">
                    @for ($i = 0; $i < 5; $i++)
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                            <path fill-rule="evenodd" d="M12 2.25c.38 0 .73.21.9.55l2.28 4.62 5.1.74c.38.06.68.33.8.7a1 1 0 01-.29 1.04l-3.7 3.6.88 5.1a1 1 0 01-1.45 1.05L12 17.77l-4.58 2.41a1 1 0 01-1.45-1.05l.88-5.1-3.7-3.6a1 1 0 01-.29-1.04c.12-.37.42-.64.8-.7l5.1-.74 2.28-4.62c.17-.34.52-.55.9-.55z" clip-rule="evenodd"/>
                        </svg>
                    @endfor
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom Auto-scroll Animation -->
<style>
@keyframes scroll {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}
</style>
