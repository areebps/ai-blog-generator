@extends('layouts.master')

@section('content')
    <a href="{{ route('providers.index') }}"
        class="inline-flex items-center text-purple-400 hover:text-purple-300 transition mb-8">
        ← Back to Providers
    </a>

    <div class="bg-gray-900 rounded-2xl p-8 border border-gray-800">
        <h1 class="text-3xl font-bold text-purple-400 mb-2">Add AI Provider</h1>
        <p class="text-gray-400 mb-8">Add any OpenAI-compatible AI provider with your own API key</p>

        <form action="{{ route('providers.store') }}" method="POST">
            @csrf

            {{-- Name --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-300 mb-2">Provider Name</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Groq, Mistral, Cohere"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-purple-500" />
                @error('name')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- API URL --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-300 mb-2">API URL</label>
                <input type="text" name="api_url" value="{{ old('api_url') }}"
                    placeholder="e.g. https://api.groq.com/openai/v1/chat/completions"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-purple-500" />
                @error('api_url')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- API Key --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-300 mb-2">API Key</label>
                <input type="password" name="api_key" value="{{ old('api_key') }}" placeholder="Your API key"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-purple-500" />
                @error('api_key')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Model --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-300 mb-2">Model Name</label>
                <input type="text" name="model" value="{{ old('model') }}" placeholder="e.g. llama-3.3-70b-versatile"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-purple-500" />
                @error('model')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Response Path --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-300 mb-2">Response Path</label>
                <input type="text" name="response_path" value="{{ old('response_path', 'choices.0.message.content') }}"
                    placeholder="e.g. choices.0.message.content"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-purple-500" />
                <p class="text-gray-500 text-xs mt-1">The JSON path where the AI response text is located. Default works for
                    most OpenAI-compatible APIs.</p>
                @error('response_path')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Is Active --}}
            <div class="mb-8">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_active" checked class="w-4 h-4 accent-purple-500" />
                    <span class="text-gray-300 text-sm">Enable this provider immediately</span>
                </label>
            </div>

            <button type="submit"
                class="w-full bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 rounded-xl transition">
                ➕ Add Provider
            </button>
        </form>
    </div>
@endsection
