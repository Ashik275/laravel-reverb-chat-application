<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-900 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <!-- Welcome Card -->
            <div class="bg-gray-800 border border-gray-700 shadow-xl rounded-2xl mb-8">
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-white">
                        Welcome Back 👋
                    </h3>
                    <p class="mt-2 text-gray-400">
                        {{ __("You're logged in!") }}
                    </p>
                </div>
            </div>

            <!-- Users Section -->
            <div class="bg-gray-800 border border-gray-700 shadow-xl rounded-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-700">
                    <h3 class="text-lg font-semibold text-white">
                        Chat Users
                    </h3>
                    <p class="text-sm text-gray-400">
                        Select a user to start chatting.
                    </p>
                </div>

                <div class="p-4 space-y-3">
                    @foreach ($users as $user)
                        <a href="{{ route('chat.show', $user->id) }}"
                            class="flex items-center justify-between p-4 rounded-xl bg-gray-700/50 hover:bg-indigo-600 transition-all duration-300 group">

                            <div class="flex items-center gap-4">
                                <!-- Avatar -->
                                <div
                                    class="w-12 h-12 rounded-full bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-lg">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>

                                <!-- User Info -->
                                <div>
                                    <h4 class="text-white font-medium group-hover:text-white">
                                        {{ $user->name }}
                                    </h4>
                                    <p class="text-sm text-gray-400">
                                        Click to open chat
                                    </p>
                                </div>
                            </div>

                            <!-- Arrow Icon -->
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
