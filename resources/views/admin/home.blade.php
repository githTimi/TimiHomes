<x-layout title="Dashboard">
    <div class="bg-gray-50 min-h-screen py-10 px-4">
        <div class="max-w-6xl mx-auto bg-white p-6 sm:p-10 rounded-2xl shadow-lg">

            <!-- Welcome Section -->
            <div class="text-center mb-10">
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-2">
                    Welcome back, {{ Auth::user()->name }} 👋
                </h2>
                <p class="text-gray-600 text-sm sm:text-base">
                    Here’s a quick overview of your real estate management dashboard.
                </p>
            </div>

            <!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
    <!-- Houses Card -->
    <div class="flex items-center justify-between bg-gradient-to-r from-amber-500 to-amber-600 text-white rounded-2xl p-6 shadow hover:shadow-lg transition">
        <div>
            <h3 class="text-lg font-semibold">Total Houses</h3>
            <p class="text-3xl font-bold mt-2">{{ $totalHouses }}</p>
            <p class="text-sm opacity-80">Listed properties</p>
        </div>
        <div class="bg-white/20 p-3 rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9.75L12 3l9 6.75M4.5 10.5v9a1.5 1.5 0 001.5 1.5h12a1.5 1.5 0 001.5-1.5v-9" />
            </svg>
        </div>
    </div>

    <!-- Requests Card -->
    <div class="flex items-center justify-between bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-2xl p-6 shadow hover:shadow-lg transition">
        <div>
            <h3 class="text-lg font-semibold">Total Requests</h3>
            <p class="text-3xl font-bold mt-2">{{ $totalRequests }}</p>
            <p class="text-sm opacity-80">Customer messages</p>
        </div>
        <div class="bg-white/20 p-3 rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h6m-7 8h8a2 2 0 002-2V6a2 2 0 00-2-2H7a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
        </div>
    </div>
</div>


            <!-- Quick Tip -->
            <div class="mt-10 text-center text-gray-500 text-sm">
                <p>Use the navigation menu to manage listings, messages, and more.</p>
            </div>

        </div>
    </div>
</x-layout>
