@extends('layouts.master')

@section('content')

    <h1 class="text-4xl font-bold text-purple-400 mb-2">Saved Posts</h1>
    <p class="text-gray-400 mb-10">All your previously generated blog posts</p>

    <a href="/" class="inline-flex items-center text-purple-400 hover:text-purple-300 transition mb-6">
        ← Back to Generator
    </a>

    @if (session('success'))
        <div class="bg-green-500/10 border border-green-500 text-green-400 px-4 py-3 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if ($posts->isEmpty())
        <div class="text-center py-20 text-gray-500">
            <p class="text-6xl mb-4">📭</p>
            <p class="text-xl">No saved posts yet</p>
            <a href="/" class="text-purple-400 hover:underline mt-2 inline-block">Generate your first post</a>
        </div>
    @else
        <div class="space-y-6">
            @foreach ($posts as $post)
                <div class="bg-gray-900 rounded-2xl p-6 border border-gray-800">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h2 class="text-xl font-semibold text-white">{{ $post->topic }}</h2>
                            <p class="text-gray-500 text-sm mt-1">{{ $post->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="flex gap-2">
                            <span
                                class="text-xs bg-purple-500/20 text-purple-300 px-3 py-1 rounded-full">{{ ucfirst($post->ai_provider) }}</span>
                            <span
                                class="text-xs bg-gray-700 text-gray-300 px-3 py-1 rounded-full">{{ ucfirst($post->tone) }}</span>
                        </div>
                    </div>
                    <p class="text-gray-400 text-sm line-clamp-3">
                        {{-- {{ $post->content }} --}}
                        {!! Str::markdown($post->content) !!}
                    </p>
                    <div class="flex gap-3 mt-4">
                        <a href="/saved/{{ $post->id }}" class="text-purple-400 hover:underline text-sm">Read more</a>
                        <form action="/saved/{{ $post->id }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-400 hover:underline text-sm">Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

@endsection
