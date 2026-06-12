@extends('layouts.master')

@section('content')
    <div class="min-h-[70vh] flex items-center justify-center">
        <div class="w-full max-w-md bg-gray-900 border border-gray-800 rounded-xl p-8">

            {{-- Title --}}
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-purple-400">🤖 AI Blog Generator</h1>
                <p class="text-gray-400 mt-2 text-sm">Forgot your password?</p>
            </div>

            <p class="text-sm text-gray-400 mb-6">
                No problem. Just enter your email address and we'll send you a password reset link.
            </p>

            {{-- Session Status --}}
            @if (session('status'))
                <div class="mb-4 text-sm text-green-400 bg-green-900/30 border border-green-700 rounded-lg px-4 py-3">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300 mb-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                        required autofocus
                        class="w-full bg-gray-800 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition" />
                    @error('email')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit --}}
                <div class="mt-6">
                    <button type="submit"
                        class="w-full bg-purple-600 hover:bg-purple-700 text-white font-semibold px-6 py-2 rounded-lg transition">
                        Email Password Reset Link
                    </button>
                </div>

                {{-- Back to login --}}
                <p class="text-center text-sm text-gray-400 mt-6">
                    Remembered your password?
                    <a href="{{ route('login') }}" class="text-purple-400 hover:text-purple-300 transition">Log in</a>
                </p>

            </form>
        </div>
    </div>
@endsection
