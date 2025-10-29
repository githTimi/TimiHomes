{{-- Contact Section --}}
<div id="contact" data-aos="fade-left"
    class="relative bg-cover bg-center bg-no-repeat text-white py-24 px-6 sm:px-12"
    style="background-image: url('/images/contact-bg.jpg');">

    <!-- Overlay -->
    <div class="absolute inset-0 bg-black/60"></div>

    <!-- Content -->
    <div class="relative z-10 max-w-4xl mx-auto text-center">

        <h2 class="text-3xl sm:text-4xl font-extrabold text-yellow-400 mb-4">
            Get In Touch With Us
        </h2>

        <p class="text-gray-200 mb-12 max-w-2xl mx-auto text-sm sm:text-base">
            Whether you're looking to buy, sell, or rent a home — we're here to help. 
            Reach out to our friendly team and we’ll get back to you shortly.
        </p>

        <!-- ✅ Success Message -->
        @if(session('success'))
            <div 
                x-data="{ show: true }" 
                x-show="show" 
                x-transition 
                x-init="setTimeout(() => show = false, 4000)" 
                class="bg-green-100 text-green-800 px-4 py-2 rounded-md text-center mb-6 max-w-md mx-auto">
                {{ session('success') }}
            </div>
        @endif

        <!-- ✅ Contact Form -->
        <form action="{{ route('contact.request') }}" method="POST"
            class="bg-white/10 backdrop-blur-md rounded-2xl shadow-xl p-6 sm:p-10 space-y-6 max-w-2xl mx-auto">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <input type="text" name="name" placeholder="Your Name" required
                    class="w-full bg-white/20 text-white placeholder-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-yellow-400 outline-none" />

                <input type="email" name="email" placeholder="Your Email" required
                    class="w-full bg-white/20 text-white placeholder-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-yellow-400 outline-none" />
            </div>

            <input type="text" name="phone" placeholder="Your Phone" required
                class="w-full bg-white/20 text-white placeholder-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-yellow-400 outline-none" />

            <input type="text" name="subject" placeholder="Subject"
                class="w-full bg-white/20 text-white placeholder-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-yellow-400 outline-none" />

            <textarea name="message" placeholder="Your Message" rows="5" required
                class="w-full bg-white/20 text-white placeholder-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-yellow-400 outline-none resize-none"></textarea>

            <button type="submit" 
                class="bg-yellow-500 hover:bg-yellow-600 text-black font-semibold rounded-xl px-6 py-3 transition-all duration-300 w-full sm:w-auto">
                Send Message
            </button>
        </form>

        <!-- ✅ Contact Info -->
        <div class="mt-12 text-gray-200 text-sm sm:text-base space-y-2">
            <p><span class="font-bold text-yellow-400">Phone:</span> +234 800 123 4567</p>
            <p><span class="font-bold text-yellow-400">Email:</span> info@timihomes.com</p>
            <p><span class="font-bold text-yellow-400">Address:</span> 24 Estate, Lagos, Nigeria</p>
        </div>
    </div>
</div>
