<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Blog Generator</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-950 text-white min-h-screen">

    {{-- Navbar --}}
    <nav class="bg-gray-900 border-b border-gray-800 px-6 py-4 flex justify-between items-center">
        <a href="{{ route('generate') }}" class="text-xl font-bold text-purple-400">🤖 AI Blog Generator</a>

        <div class="flex items-center gap-6">
            @auth
                <a href="{{ route('generate') }}" class="text-gray-300 hover:text-purple-400 transition">Generate</a>
                <a href="{{ route('saved') }}" class="text-gray-300 hover:text-purple-400 transition">Saved Posts</a>
                <a href="{{ route('providers.index') }}" class="text-gray-300 hover:text-purple-400 transition">🤖 AI
                    Providers</a>

                {{-- User Dropdown --}}
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open"
                        class="flex items-center gap-2 text-gray-300 hover:text-purple-400 transition">
                        <div class="w-8 h-8 rounded-full bg-purple-600 flex items-center justify-center text-sm font-bold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <span>{{ auth()->user()->name }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="open" @click.outside="open = false"
                        class="absolute right-0 mt-2 w-48 bg-gray-800 border border-gray-700 rounded-lg shadow-lg z-50">
                        <div class="px-4 py-3 border-b border-gray-700">
                            <p class="text-sm text-white font-medium">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-400 truncate">{{ auth()->user()->email }}</p>
                        </div>
                        <a href="{{ route('profile.edit') }}"
                            class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-purple-400 transition">
                            👤 Profile
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full text-left px-4 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-red-400 transition">
                                🚪 Logout
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="text-gray-300 hover:text-purple-400 transition">Login</a>
                <a href="{{ route('register') }}"
                    class="bg-purple-600 hover:bg-purple-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">Register</a>
            @endauth
        </div>
    </nav>

    {{-- Main Content --}}
    <main class="max-w-4xl mx-auto px-6 py-10">
        @yield('content')
    </main>

</body>

</html>
