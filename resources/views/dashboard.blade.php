<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-white">
                Dashboard
            </h2>

            <div class="text-sm text-gray-400">
                Welcome, {{ auth()->user()->name }}
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-black py-8">

        <div class="max-w-6xl mx-auto px-4">

            <!-- Stats -->
            <div class="grid md:grid-cols-3 gap-5 mb-8">

                <div class="bg-gray-800 rounded-2xl p-5 border border-gray-700">
                    <h4 class="text-gray-400 text-sm">Friends</h4>
                    <p class="text-3xl font-bold text-white mt-2">128</p>
                </div>

                <div class="bg-gray-800 rounded-2xl p-5 border border-gray-700">
                    <h4 class="text-gray-400 text-sm">Posts</h4>
                    <p class="text-3xl font-bold text-white mt-2">34</p>
                </div>

                <div class="bg-gray-800 rounded-2xl p-5 border border-gray-700">
                    <h4 class="text-gray-400 text-sm">Messages</h4>
                    <p class="text-3xl font-bold text-white mt-2">56</p>
                </div>

            </div>

            <!-- Welcome Card -->
            <div class="bg-gray-800 border border-gray-700 rounded-3xl p-6 mb-8 shadow-xl">
                <h3 class="text-2xl font-bold text-white">
                    👋 Welcome Back
                </h3>

                <p class="text-gray-400 mt-2">
                    Connect with friends, start conversations and grow your network.
                </p>
            </div>

            <!-- Users Section -->
            <div class="bg-gray-800 border border-gray-700 rounded-3xl shadow-xl">

                <div class="p-6 border-b border-gray-700">

                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                        <div>
                            <h3 class="text-xl font-semibold text-white">
                                People
                            </h3>

                            <p class="text-sm text-gray-400">
                                Start chatting with your friends.
                            </p>
                        </div>

                        <input type="text" placeholder="Search users..."
                            class="bg-gray-700 border border-gray-600 rounded-xl px-4 py-2 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                </div>

                <div class="p-5 space-y-4">

                    @foreach ($users as $user)
                        <a href="{{ route('chat.show', $user->id) }}"
                            class="group flex items-center justify-between bg-gray-700/40 hover:bg-indigo-600 rounded-2xl p-4 transition duration-300">

                            <div class="flex items-center gap-4">

                                <!-- Avatar -->
                                <div class="relative">

                                    <div
                                        class="w-14 h-14 rounded-full bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-lg">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>

                                    <!-- Online Status -->
                                    <span
                                        class="absolute bottom-0 right-0 w-4 h-4 bg-green-500 border-2 border-gray-800 rounded-full"></span>

                                </div>

                                <div>
                                    <h4 class="font-semibold text-white">
                                        {{ $user->name }}
                                    </h4>

                                    <p class="text-sm text-gray-400 group-hover:text-indigo-100">
                                        Active now
                                    </p>
                                </div>

                            </div>

                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400 group-hover:text-white"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5l7 7-7 7" />
                            </svg>

                        </a>
                    @endforeach

                </div>

            </div>

        </div>

    </div>
</x-app-layout>
