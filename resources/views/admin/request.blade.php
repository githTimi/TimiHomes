<x-layout title="Message Requests">
    <div class="bg-gray-50 min-h-screen py-10 px-4">
        <div class="max-w-6xl mx-auto bg-white p-6 sm:p-10 rounded-2xl shadow-lg">
            
            <!-- Header -->
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-2 text-center">
                Welcome to TimiHomes, {{ Auth::user()->name }}
            </h2>
            <p class="text-gray-600 text-center mb-8">View all customer message requests</p>

            <!-- Success Message -->
            @if(session('success'))
                <div 
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="bg-green-100 text-green-800 px-4 py-2 rounded-md text-center mb-6"
                >
                    {{ session('success') }}
                </div>
            @endif

            <!-- Desktop Table -->
            <div class="hidden sm:block overflow-x-auto">
                <table class="min-w-full border border-gray-200 bg-white rounded-lg shadow">
                    <thead>
                        <tr class="bg-gray-100 text-left text-gray-700">
                            <th class="p-3 border-b font-semibold">Name</th>
                            <th class="p-3 border-b font-semibold">Email</th>
                            <th class="p-3 border-b font-semibold">Phone</th>
                            <th class="p-3 border-b font-semibold">Subject</th>
                            <th class="p-3 border-b font-semibold">Message</th>
                            <th class="p-3 border-b font-semibold text-center">Date</th>
                            <th class="p-3 border-b font-semibold text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $request)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-3 border-b">{{ $request->name }}</td>
                                <td class="p-3 border-b">{{ $request->email }}</td>
                                <td class="p-3 border-b">{{ $request->phone }}</td>
                                <td class="p-3 border-b">{{ $request->subject }}</td>
                                <td class="p-3 border-b max-w-xs break-words">{{ $request->message }}</td>
                                <td class="p-3 border-b text-center text-gray-500 text-sm">
                                    {{ $request->created_at->format('M d, Y') }}
                                </td>
                                <td class="p-3 border-b text-center">
                                    <form action="{{ route('admin.requests.destroy', $request->id) }}" method="POST" 
                                          onsubmit="return confirm('Are you sure you want to delete this request?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md text-sm transition">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center p-6 text-gray-500">
                                    No messages yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile Cards -->
            <div class="sm:hidden space-y-4">
                @forelse($requests as $request)
                    <div class="bg-gray-100 rounded-xl p-4 shadow-md border border-gray-200">
                        <div class="flex justify-between items-center mb-2">
                            <h3 class="text-lg font-semibold text-gray-800">{{ $request->name }}</h3>
                            <span class="text-xs text-gray-500">{{ $request->created_at->format('M d, Y') }}</span>
                        </div>
                        <p class="text-sm text-gray-700 mb-1"><strong>Email:</strong> {{ $request->email }}</p>
                        <p class="text-sm text-gray-700 mb-1"><strong>Phone:</strong> {{ $request->phone }}</p>
                        <p class="text-sm text-gray-700 mb-1"><strong>Subject:</strong> {{ $request->subject }}</p>
                        <p class="text-sm text-gray-700 mt-2"><strong>Message:</strong> {{ $request->message }}</p>

                        <form action="{{ route('admin.requests.destroy', $request->id) }}" method="POST" 
                              class="mt-4"
                              onsubmit="return confirm('Are you sure you want to delete this request?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                class="w-full bg-red-500 hover:bg-red-600 text-white py-2 rounded-md text-sm transition">
                                Delete Request
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-center text-gray-500 py-6">No messages yet.</p>
                @endforelse
            </div>

        </div>
    </div>
</x-layout>
