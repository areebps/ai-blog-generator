@extends('layouts.master')

@section('content')
    {{-- Back link --}}
    <a href="/saved" class="inline-flex items-center text-purple-400 hover:text-purple-300 transition mb-8">
        ← Back to Saved Posts
    </a>

    <div class="bg-gray-900 rounded-2xl p-8 border border-gray-800">

        {{-- Header --}}
        <div class="flex justify-between items-start mb-6">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">{{ $post->topic }}</h1>
                <p class="text-gray-500 text-sm">{{ $post->created_at->diffForHumans() }}</p>
            </div>
            <div class="flex gap-2">
                <span
                    class="text-xs bg-purple-500/20 text-purple-300 px-3 py-1 rounded-full">{{ ucfirst($post->ai_provider) }}</span>
                <span class="text-xs bg-gray-700 text-gray-300 px-3 py-1 rounded-full">{{ ucfirst($post->tone) }}</span>
            </div>
        </div>

        <hr class="border-gray-700 mb-6">

        {{-- Content --}}
        <div class="text-gray-300 whitespace-pre-wrap leading-relaxed">
            {!! $post->html_content !!}
        </div>

        {{-- Footer actions --}}
        <div class="flex gap-4 mt-8 pt-6 border-t border-gray-700">
            <a href="/" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-xl transition text-sm">
                ✨ Generate New Post
            </a>

            {{-- ✅ Copy to Clipboard Button --}}
            <button type="button" onclick="copyToClipboard()" id="copyBtn"
                class="bg-gray-700 hover:bg-gray-600 text-white px-6 py-2 rounded-xl transition text-sm">
                📋 Copy to Clipboard
            </button>

            <form action="/saved/{{ $post->id }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="bg-red-500/10 hover:bg-red-500/20 text-red-400 px-6 py-2 rounded-xl transition text-sm">
                    🗑️ Delete Post
                </button>
            </form>
        </div>

    </div>
@endsection
