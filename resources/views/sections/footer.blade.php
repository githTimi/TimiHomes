{{-- Footer Section --}}
<footer class="bg-gray-900 text-gray-300 py-12 px-6 sm:px-12" data-aos="fade-up">
    <div class="max-w-6xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">

        <!-- Brand -->
        <div>
            <h3 class="text-2xl font-bold text-yellow-500 mb-3">TimiHomes</h3>
            <p class="text-sm text-gray-400">
                Building trust, comfort, and excellence — helping you find your perfect home with ease.
            </p>
        </div>

        <!-- Quick Links -->
        <div>
            <h4 class="text-lg font-semibold text-white mb-3">Quick Links</h4>
            <ul class="space-y-2 text-sm">
                <li><a href="#home" class="hover:text-yellow-400 transition">Home</a></li>
                <li><a href="{{ url('/login') }}"  class="hover:text-yellow-400 transition">Agent Login</a></li>
                <li><a href="{{ url('/register') }}" class="hover:text-yellow-400 transition">Agent Register</a></li>
            </ul>
        </div>