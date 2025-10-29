<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'TimiHomes Dashboard' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

</head>
<body class="bg-gray-100">
<div x-data="{ open: true, mobileOpen: false }" class="flex h-screen overflow-hidden">

    <!-- Sidebar (Desktop) -->
    <div 
        :class="open ? 'w-64' : 'w-20'"
        class="hidden md:flex flex-col bg-gray-900 text-white fixed h-full top-0 left-0 transition-all duration-300 z-30"
    >
        <!-- Header + Toggle -->
        <div class="flex items-center justify-between p-4 border-b border-gray-700">
            <span x-show="open" class="text-lg font-semibold">TimiHomes</span>
            <button @click="open = !open" class="text-gray-400 hover:text-white focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        <!-- Menu Items -->
        <nav class="flex-1 p-2 space-y-2">
            <a href="{{ route('admin.home') }}" class="flex items-center space-x-2 px-3 py-2 rounded hover:bg-gray-800 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 12l2-2m0 0l7-7 7 7m-9 2v8m0-8h8m0 0l2 2M3 12h18"/>
                </svg>
                <span x-show="open">Dashboard</span>
            </a>

            <a href="{{ url('/house') }}" class="flex items-center space-x-2 px-3 py-2 rounded hover:bg-gray-800 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M8 7V3m8 4V3m-9 8h10m-11 8h12a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <span x-show="open">Houses</span>
            </a>

            <a href="{{ route('admin.requests') }}" class="flex items-center space-x-2 px-3 py-2 rounded hover:bg-gray-800 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 8h2a2 2 0 012 2v10l-4-4H7a2 2 0 01-2-2V4a2 2 0 012-2h7"/>
                </svg>
                <span x-show="open">User Requests</span>
            </a>
        </nav>
    </div>

    <!-- Mobile Sidebar -->
    <div 
        x-show="mobileOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform -translate-x-full"
        x-transition:enter-end="opacity-100 transform translate-x-0"
        x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="opacity-100 transform translate-x-0"
        x-transition:leave-end="opacity-0 transform -translate-x-full"
        class="fixed inset-y-0 left-0 w-64 bg-gray-900 text-white z-40 md:hidden"
    >
        <div class="flex items-center justify-between p-4 border-b border-gray-700">
            <span class="text-lg font-semibold">TimiHomes</span>
            <button @click="mobileOpen = false" class="text-gray-400 hover:text-white focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <nav class="flex-1 p-2 space-y-2">
            <a href="{{ route('admin.home') }}" class="block px-3 py-2 rounded hover:bg-gray-800">Dashboard</a>
            <a href="{{ url('/house') }}" class="block px-3 py-2 rounded hover:bg-gray-800">Houses</a>
            <a href="{{ route('admin.requests') }}" class="block px-3 py-2 rounded hover:bg-gray-800">User Requests</a>
        </nav>
    </div>

    <!-- Overlay -->
    <div 
        x-show="mobileOpen"
        x-transition.opacity
        @click="mobileOpen = false"
        class="fixed inset-0 bg-black bg-opacity-50 z-30 md:hidden"
    ></div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col transition-all duration-300"
         :class="open ? 'md:ml-64' : 'md:ml-20'">
        
        <!-- Top Navbar (Mobile Toggle) -->
        <header class="flex items-center justify-between bg-white shadow px-4 py-3 md:hidden">
            <button @click="mobileOpen = true" class="text-gray-600 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <h1 class="font-semibold text-lg">{{ $title ?? 'Dashboard' }}</h1>
        </header>

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto p-6">
            {{ $slot }}
        </main>
    </div>
</div>

@livewireScripts
 
</body>
</html>
