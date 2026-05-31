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
        <a href="/" class="text-xl font-bold text-purple-400">🤖 AI Blog Generator</a>
        <div class="flex gap-6">
            <a href="/" class="text-gray-300 hover:text-purple-400 transition">Generate</a>
            <a href="/saved" class="text-gray-300 hover:text-purple-400 transition">Saved Posts</a>
            <a href="{{ route('providers.index') }}" class="text-gray-300 hover:text-purple-400 transition">🤖 AI Providers</a>
        </div>
    </nav>

    {{-- Main Content --}}
    <main class="max-w-4xl mx-auto px-6 py-10">
        @yield('content')
    </main>

</body>

</html>
