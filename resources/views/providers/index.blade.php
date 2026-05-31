@extends('layouts.master')

@section('content')

    <div class="flex justify-between items-center mb-10">
        <div>
            <h1 class="text-4xl font-bold text-purple-400 mb-2">AI Providers</h1>
            <p class="text-gray-400">Manage your AI providers and API keys</p>
        </div>
        <div class="flex gap-3">
            <a href="/" class="text-gray-400 hover:text-white text-sm transition">
                ← Back to Generator
            </a>
            <a href="{{ route('providers.create') }}"
                class="bg-purple-600 hover:bg-purple-700 text-white px-5 py-2 rounded-xl transition text-sm font-semibold">
                ➕ Add Provider
            </a>
        </div>
    </div>

    {{-- Success message --}}
    @if (session('success'))
        <div class="bg-green-500/10 border border-green-500 text-green-400 px-4 py-3 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    {{-- Empty state --}}
    @if ($providers->isEmpty())
        <div class="text-center py-20 text-gray-500">
            <p class="text-6xl mb-4">🤖</p>
            <p class="text-xl">No AI providers added yet</p>
            <a href="{{ route('providers.create') }}" class="text-purple-400 hover:underline mt-2 inline-block">Add your
                first provider</a>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($providers as $provider)
                <div
                    class="bg-gray-900 rounded-2xl p-6 border {{ $provider->is_active ? 'border-gray-800' : 'border-gray-700 opacity-60' }}">
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="flex items-center gap-3 mb-1">
                                <h2 class="text-xl font-semibold text-white">{{ $provider->name }}</h2>
                                <span
                                    class="text-xs px-2 py-1 rounded-full {{ $provider->is_active ? 'bg-green-500/20 text-green-400' : 'bg-gray-700 text-gray-400' }}">
                                    {{ $provider->is_active ? '● Active' : '○ Inactive' }}
                                </span>
                            </div>
                            <p class="text-gray-500 text-sm">Model: {{ $provider->model }}</p>
                            <p class="text-gray-500 text-sm">API URL: {{ $provider->api_url }}</p>
                            <p class="text-gray-500 text-sm">API Key: {{ '••••••••' . substr($provider->api_key, -6) }}</p>
                        </div>
                        <div class="flex gap-3 items-center">

                            {{-- Toggle --}}
                            <form action="{{ route('providers.toggle', $provider) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="{{ $provider->is_active ? 'bg-yellow-500/10 text-yellow-400 hover:bg-yellow-500/20' : 'bg-green-500/10 text-green-400 hover:bg-green-500/20' }} px-4 py-2 rounded-xl transition text-sm">
                                    {{ $provider->is_active ? '⏸ Disable' : '▶ Enable' }}
                                </button>
                            </form>

                            {{-- Edit --}}
                            <a href="{{ route('providers.edit', $provider) }}"
                                class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-xl transition text-sm">
                                ✏️ Edit
                            </a>

                            {{-- Delete --}}
                            <form action="{{ route('providers.destroy', $provider) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    onclick="return confirm('Are you sure you want to delete {{ $provider->name }}?')"
                                    class="bg-red-500/10 hover:bg-red-500/20 text-red-400 px-4 py-2 rounded-xl transition text-sm">
                                    🗑️ Delete
                                </button>
                            </form>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

@endsection
