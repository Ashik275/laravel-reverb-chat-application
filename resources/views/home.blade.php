<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MySocial</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-pink-50">

    <!-- HEADER -->
    <header class="backdrop-blur bg-white/70 border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto flex items-center justify-between px-6 py-4">

            <!-- Logo -->
            <div class="flex items-center gap-2 text-2xl font-extrabold text-indigo-600">
                <span class="w-3 h-3 bg-indigo-600 rounded-full"></span>
                MySocial
            </div>

            <!-- AUTH NAV -->
            <div class="flex items-center gap-4 text-sm font-medium">
                @if (Route::has('login'))
                    <livewire:welcome.navigation />
                @endif
            </div>

        </div>
    </header>


    <!-- HERO SECTION -->
    <main class="max-w-6xl mx-auto px-6 py-16 grid grid-cols-1 md:grid-cols-2 items-center gap-12">

        <!-- LEFT CONTENT -->
        <div>
            <h1 class="text-5xl md:text-6xl font-extrabold text-gray-900 leading-tight">
                Connect, Share & Grow with Your World 🌍
            </h1>

            <p class="mt-6 text-gray-600 text-lg leading-relaxed">
                MySocial makes it easy to connect with friends, share your moments,
                and explore what’s happening around you in real time.
            </p>

            <div class="mt-8 flex flex-wrap gap-4">
                <a href="{{ route('register') }}"
                    class="px-6 py-3 rounded-xl bg-green-500 text-white font-semibold shadow-lg hover:bg-green-600 transition">
                    Create Account
                </a>

                <a href="{{ route('login') }}"
                    class="px-6 py-3 rounded-xl bg-indigo-600 text-white font-semibold shadow-lg hover:bg-indigo-700 transition">
                    Login
                </a>
            </div>

            <!-- small stats -->
            <div class="mt-10 flex gap-8 text-sm text-gray-500">
                <div>
                    <div class="text-xl font-bold text-gray-900">10k+</div>
                    Users
                </div>
                <div>
                    <div class="text-xl font-bold text-gray-900">50k+</div>
                    Posts shared
                </div>
                <div>
                    <div class="text-xl font-bold text-gray-900">24/7</div>
                    Active
                </div>
            </div>
        </div>

        <!-- RIGHT CONTENT (VISUAL CARD) -->
        <div class="relative">

            <!-- floating card 1 -->
            <div class="absolute -top-6 -left-6 bg-white shadow-xl rounded-2xl p-4 w-48 animate-pulse">
                <div class="text-sm font-semibold text-gray-800">New Friend Request</div>
                <div class="text-xs text-gray-500 mt-1">John Doe wants to connect</div>
            </div>

            <!-- main card -->
            <div class="bg-white shadow-2xl rounded-3xl p-8">
                <div
                    class="h-64 bg-gradient-to-br from-indigo-500 to-pink-500 rounded-2xl flex items-center justify-center text-white text-lg font-bold">
                    Social Feed Preview
                </div>

                <div class="mt-6 space-y-3">
                    <div class="h-3 bg-gray-200 rounded w-3/4"></div>
                    <div class="h-3 bg-gray-200 rounded w-1/2"></div>
                    <div class="h-3 bg-gray-200 rounded w-2/3"></div>
                </div>
            </div>

            <!-- floating card 2 -->
            <div class="absolute -bottom-6 -right-6 bg-white shadow-xl rounded-2xl p-4 w-52">
                <div class="text-sm font-semibold text-gray-800">Trending Now 🔥</div>
                <div class="text-xs text-gray-500 mt-1">#social #connect #friends</div>
            </div>

        </div>

    </main>

</body>

</html>
