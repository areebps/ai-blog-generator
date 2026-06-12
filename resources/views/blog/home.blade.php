@extends('layouts.master')

@section('content')
    <h1 class="text-4xl font-bold text-center text-purple-400 mb-2">AI Blog Generator</h1>
    <p class="text-center text-gray-400 mb-10">Generate a full blog post using your favorite AI</p>

    {{-- Link to saved posts --}}
    <div class="flex justify-end mb-6">
        <a href="/saved" class="text-purple-400 hover:text-purple-300 transition text-sm">
            📚 View Saved Posts →
        </a>
    </div>

    {{-- ERROR BLOCK GOES HERE --}}
    @isset($error)
        <div class="bg-red-500/10 border border-red-500 rounded-2xl p-6 mb-8">
            <div class="flex items-start gap-3">
                <span class="text-2xl">⚠️</span>
                <div>
                    <h3 class="text-red-400 font-semibold text-lg mb-1">
                        Generation Failed — {{ ucfirst($provider ?? 'AI') }}
                    </h3>
                    <p class="text-red-300 text-sm leading-relaxed">{{ $error }}</p>

                    @if (str_contains(strtolower($error), 'quota') || str_contains(strtolower($error), 'exceeded'))
                        <p class="text-gray-400 text-sm mt-3">
                            💡 <strong class="text-white">Tip:</strong> You've hit the free tier limit for this provider.
                            Try <strong class="text-purple-400">⚡ Groq</strong> or <strong class="text-purple-400">🌊
                                Mistral</strong> instead.
                        </p>
                    @endif

                    @if (str_contains(strtolower($error), 'decommissioned') || str_contains(strtolower($error), 'deprecated'))
                        <p class="text-gray-400 text-sm mt-3">
                            💡 <strong class="text-white">Tip:</strong> The AI model being used is outdated.
                            Please contact the developer to update the model name.
                        </p>
                    @endif

                    @if (str_contains(strtolower($error), 'invalid') ||
                            str_contains(strtolower($error), 'unauthorized') ||
                            str_contains(strtolower($error), 'authentication'))
                        <p class="text-gray-400 text-sm mt-3">
                            💡 <strong class="text-white">Tip:</strong> Your API key might be invalid or expired.
                            Double check your <strong class="text-white">.env</strong> file.
                        </p>
                    @endif

                </div>
            </div>
        </div>
    @endisset

    {{-- Form --}}
    <div class="bg-gray-900 rounded-2xl p-8 border border-gray-800 mb-10">
        <form action="/generate" method="POST" id="generateForm">
            @csrf

            {{-- Topic --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-300 mb-2">Blog Topic</label>
                <input type="text" name="topic" placeholder="e.g. The future of AI in healthcare"
                    value="{{ old('topic', $old_topic ?? '') }}"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-purple-500" />
                @error('topic')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- AI Provider --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-300 mb-2">Select AI</label>
                {{-- @dump($providers) --}}
                @if ($providers->isEmpty())
                    <div class="bg-yellow-500/10 border border-yellow-500 text-yellow-400 px-4 py-3 rounded-xl">
                        ⚠️ No active AI providers found.
                        <a href="{{ route('providers.create') }}" class="underline">Add one here</a>
                    </div>
                @else
                    <div class="grid grid-cols-3 gap-4">
                        @foreach ($providers as $provider)
                            <label class="cursor-pointer">
                                <input type="radio" name="ai_provider" value="{{ $provider->id }}" class="hidden peer"
                                    {{ old('ai_provider', $providers->first()->id) == $provider->id ? 'checked' : '' }}>
                                <div
                                    class="text-center border border-gray-700 rounded-xl py-3 px-4 peer-checked:border-purple-500 peer-checked:bg-purple-500/10 hover:border-purple-400 transition">
                                    {{ $provider->name }}
                                </div>
                            </label>
                        @endforeach
                    </div>
                @endif
                @error('ai_provider')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tone --}}
            <div class="mb-8">
                <label class="block text-sm font-medium text-gray-300 mb-2">Tone</label>
                <div class="grid grid-cols-3 gap-4">
                    @foreach (['professional' => '👔 Professional', 'casual' => '😊 Casual', 'creative' => '🎨 Creative'] as $value => $label)
                        <label class="cursor-pointer">
                            <input type="radio" name="tone" value="{{ $value }}" class="hidden peer"
                                {{ old('tone', $old_tone ?? 'professional') == $value ? 'checked' : '' }}>
                            <div
                                class="text-center border border-gray-700 rounded-xl py-3 px-4 peer-checked:border-purple-500 peer-checked:bg-purple-500/10 hover:border-purple-400 transition">
                                {{ $label }}
                            </div>
                        </label>
                    @endforeach
                </div>
                @error('tone')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit --}}
            <button type="submit"
                class="w-full bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 rounded-xl transition">
                ✨ Generate Blog Post
            </button>
        </form>
    </div>

    {{-- Generated Result --}}
    @isset($post)
        <div class="bg-gray-900 rounded-2xl p-8 border border-purple-800">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-purple-400">Generated Post</h2>
                <div class="flex gap-3">
                    <span
                        class="text-xs bg-purple-500/20 text-purple-300 px-3 py-1 rounded-full">{{ ucfirst($post->ai_provider) }}</span>
                    <span class="text-xs bg-gray-700 text-gray-300 px-3 py-1 rounded-full">{{ ucfirst($post->tone) }}</span>
                </div>
            </div>
            <div id="postContent" class="prose prose-invert max-w-none text-gray-300 whitespace-pre-wrap leading-relaxed">
                {{-- {{ $post->content }} --}}
                {!! Str::markdown($post->content) !!}
            </div>
            <div class="mt-6 flex gap-4">
                <button onclick="copyToClipboard()" id="copyBtn"
                    class="bg-gray-700 hover:bg-gray-600 text-white px-6 py-2 rounded-xl transition">
                    📋 Copy to Clipboard
                </button>
                <a href="/saved" class="bg-gray-700 hover:bg-gray-600 text-white px-6 py-2 rounded-xl transition">
                    View Saved Posts
                </a>
            </div>
        </div>
    @endisset

    {{-- Loading Overlay --}}
    <div id="loadingOverlay"
        class="fixed inset-0 z-50 flex-col items-center justify-center bg-gray-950/90 backdrop-blur-sm hidden">
        <div class="flex flex-col items-center gap-6">
            {{-- Spinner --}}
            <div class="w-16 h-16 rounded-full border-4 border-gray-700 border-t-purple-500 animate-spin"></div>
            {{-- Text --}}
            <div class="text-center">
                <p class="text-white text-lg font-semibold">Generating your blog post...</p>
                <p class="text-gray-400 text-sm mt-1">This may take a few seconds</p>
            </div>
            {{-- Animated dots --}}
            <div class="flex gap-2">
                <div class="w-2 h-2 rounded-full bg-purple-500 animate-bounce" style="animation-delay: 0ms"></div>
                <div class="w-2 h-2 rounded-full bg-purple-500 animate-bounce" style="animation-delay: 150ms"></div>
                <div class="w-2 h-2 rounded-full bg-purple-500 animate-bounce" style="animation-delay: 300ms"></div>
            </div>
        </div>
    </div>

@endsection
