<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-cover bg-center"
         style="background-image: url('{{ asset('images/bg-login.jpg') }}');">

        <div class="w-full max-w-md bg-white/90 backdrop-blur-sm rounded-2xl shadow-xl p-8 space-y-6">

            <!-- Logo -->
            <div class="flex justify-center">
                <img src="{{ asset('images/tim2.png') }}" alt="TimiEstates Logo" class="h-20 w-auto">
            </div>

            <!-- Welcome Text -->
            <h2 class="text-center text-2xl font-bold text-gray-800">
                Welcome Back to <span class="text-indigo-600">TimiEstates</span>
            </h2>

            <!-- Flash Message -->
            @if (session('status'))
                <div class="text-sm text-green-600 text-center">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input id="email" name="email" type="email" required autofocus
                           class="mt-1 w-full px-3 py-2 border rounded-lg focus:ring focus:ring-indigo-300 focus:outline-none" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Password</label>
                    <input id="password" name="password" type="password" required
                           class="mt-1 w-full px-3 py-2 border rounded-lg focus:ring focus:ring-indigo-300 focus:outline-none" />
                </div>

                <div class="flex justify-between items-center">
                    <label class="inline-flex items-center text-sm text-gray-600">
                        <input type="checkbox" name="remember" class="rounded">
                        <span class="ml-2">Remember me</span>
                    </label>

                    <a href="{{ route('password.request') }}" class="text-sm text-indigo-600 hover:text-indigo-800">
                        Forgot password?
                    </a>
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg transition">
                    Log In
                </button>
            </form>

            <p class="text-center text-sm text-gray-600">
                Don’t have an account?
                <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">Register</a>
            </p>
        </div>
    </div>
</x-guest-layout>
