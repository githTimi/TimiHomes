<nav class="bg-black/40 text-gray-200 fixed top-0 left-0 w-full z-50 shadow-md overflow-x-hidden">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between h-16">

      <!-- Logo (constrained) -->
      <div class="flex-shrink-0">
        <a href="#home" class="tracking-wide text-white hover:text-purple-400 transition">
          <!-- NOTE: use small heights and 'object-contain' to avoid overflow -->
          <img src="{{ asset('images/tim2.png') }}" alt="Timi Portfolio"
               class="h-10 sm:h-12 w-auto block object-contain max-w-full" />
        </a>
      </div>

      <!-- Desktop Menu -->
      <div class="hidden sm:flex space-x-8">
        <a href="#home" class="hover:text-purple-500 transition">Home</a>
        <a href="#about" class="hover:text-purple-500 transition">Houses</a>
        <a href="#service" class="hover:text-purple-500 transition">Services</a>
        <a href="#review" class="hover:text-purple-500 transition">Review</a>
        <a href="#contact" class="hover:text-purple-500 transition">Contact</a>
      </div>

      <!-- Mobile Menu Button -->
      <div class="sm:hidden flex items-center">
        <button id="menu-btn" class="p-2 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-400">
          <svg class="w-6 h-6 text-gray-200" fill="none" stroke="currentColor" stroke-width="2"
               viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16m-7 6h7" />
          </svg>
        </button>
      </div>

    </div>
  </div>

  <!-- Mobile Menu: positioned absolutely so it won't expand page width -->
  <div id="mobile-menu"
       class="hidden sm:hidden absolute top-full left-0 right-0 bg-gray-900 border-t border-gray-700 z-40"
       style="min-width:100%;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="py-2">
        <a href="#home" class="block px-4 py-3 text-gray-200 hover:text-purple-400 transition">Home</a>
        <a href="#about" class="block px-4 py-3 text-gray-200 hover:text-purple-400 transition">Houses</a>
        <a href="#service" class="block px-4 py-3 text-gray-200 hover:text-purple-400 transition">Services</a>
        <a href="#review" class="block px-4 py-3 text-gray-200 hover:text-purple-400 transition">Review</a>
        <a href="#contact" class="block px-4 py-3 text-gray-200 hover:text-purple-400 transition">Contact</a>
      </div>
    </div>
  </div>
</nav>

<!-- Toggle script (paste before the closing </body>) -->
<script>
  (function () {
    const btn = document.getElementById('menu-btn');
    const menu = document.getElementById('mobile-menu');

    btn?.addEventListener('click', () => {
      // toggle visibility
      menu.classList.toggle('hidden');

      // also lock body scroll when menu is open (optional)
      if (!menu.classList.contains('hidden')) {
        document.documentElement.style.overflowX = 'hidden';
        // keep vertical scrolling but prevent horizontal shift
      } else {
        document.documentElement.style.overflowX = '';
      }
    });

    // close menu on resize to avoid weird states
    window.addEventListener('resize', () => {
      if (window.innerWidth >= 640) { // sm breakpoint
        menu.classList.add('hidden');
        document.documentElement.style.overflowX = '';
      }
    });
  })();
</script>
