<div class="h-screen flex flex-col bg-gray-100">

    <!-- Header -->
    <div class="fixed top-0 w-full bg-gradient-to-r from-green-500 to-emerald-600 text-white shadow-lg z-50">
        <div class="flex items-center justify-between px-4 h-16">

            <a href="/dashboard">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 hover:scale-110 transition">
                    <path fill="currentColor"
                        d="M9.41 11H17a1 1 0 0 1 0 2H9.41l2.3 2.3a1 1 0 1 1-1.42 1.4l-4-4a1 1 0 0 1 0-1.4l4-4a1 1 0 0 1 1.42 1.4L9.4 11z" />
                </svg>
            </a>

            <div class="flex items-center gap-3">
                <img src="https://i.pravatar.cc/40" class="w-10 h-10 rounded-full border-2 border-white">

                <div>
                    <h2 class="font-semibold">{{ $user->name }}</h2>
                    <p class="text-xs text-green-100">Online</p>
                </div>
            </div>

            <button>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6">
                    <path fill="currentColor"
                        d="M12 7a2 2 0 1 1 0-4 2 2 0 0 1 0 4zm0 7a2 2 0 1 1 0-4 2 2 0 0 1 0 4zm0 7a2 2 0 1 1 0-4 2 2 0 0 1 0 4z" />
                </svg>
            </button>

        </div>
    </div>

    <!-- Messages -->
    <div class="flex-1 overflow-y-auto pt-20 pb-24 px-3 bg-[url('/images/chat-bg.png')] bg-cover">

        @foreach ($messages as $message)
            @if ($message['sender'] != auth()->user()->name)
                <div class="flex mb-4">
                    <div class="bg-white text-gray-800 max-w-xs md:max-w-md px-4 py-3 rounded-2xl rounded-bl-sm shadow">
                        {{ $message['sender'] }} : {{ $message['message'] }}

                        <div class="text-[10px] text-gray-400 mt-1">
                            {{ $message['created_at'] }}
                        </div>
                    </div>
                </div>
            @else
                <div class="flex justify-end mb-4">
                    <div
                        class="bg-green-500 text-white max-w-xs md:max-w-md px-4 py-3 rounded-2xl rounded-br-sm shadow-lg">
                        {{ $message['message'] }} : You

                        <div class="text-[10px] text-green-100 mt-1 text-right">
                            {{ $message['created_at'] }} ✓✓
                        </div>
                    </div>
                </div>
            @endif
        @endforeach

    </div>

    <!-- Input -->
    <div class="fixed bottom-0 w-full bg-white/90 backdrop-blur-lg border-t border-gray-200 p-3">

        <form wire:submit.prevent="sendMessage" class="flex items-center gap-2">

            <textarea wire:model="message" rows="1" placeholder="Type a message..."
                class="flex-1 resize-none rounded-full px-5 py-3 bg-gray-100 border-none focus:ring-2 focus:ring-green-400"></textarea>

            <button type="submit"
                class="w-12 h-12 flex items-center justify-center rounded-full bg-green-500 text-white shadow-lg hover:bg-green-600 transition">

                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 512 512">
                    <path
                        d="M476 3.2L12.5 270.6c-18.1 10.4-15.8 35.6 2.2 43.2L121 358.4l287.3-253.2c5.5-4.9 13.3 2.6 8.6 8.3L176 407v80.5c0 23.6 28.5 32.9 42.5 15.8L282 426l124.6 52.2c14.2 6 30.4-2.9 33-18.2l72-432C515 7.8 493.3-6.8 476 3.2z" />
                </svg>

            </button>

        </form>

    </div>

</div>
