@extends('layouts.master')

@section('content')
    <div class="min-h-[70vh] flex items-center justify-center">
        <div class="w-full max-w-md bg-gray-900 border border-gray-800 rounded-xl p-8">

            {{-- Logo/Title --}}
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-purple-400">🤖 AI Blog Generator</h1>
                <p class="text-gray-400 mt-2 text-sm">Welcome back! Please log in.</p>
            </div>

            {{-- Session Status --}}
            @if (session('status'))
                <div class="mb-4 text-sm text-green-400 bg-green-900/30 border border-green-700 rounded-lg px-4 py-3">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300 mb-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        autocomplete="username"
                        class="w-full bg-gray-800 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition" />
                    @error('email')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="mt-4">
                    <label for="password" class="block text-sm font-medium text-gray-300 mb-1">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                        class="w-full bg-gray-800 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition" />
                    @error('password')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember Me --}}
                <div class="mt-4">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input id="remember_me" type="checkbox" name="remember"
                            class="rounded border-gray-600 bg-gray-800 text-purple-600 focus:ring-purple-500" />
                        <span class="ms-2 text-sm text-gray-400">Remember me</span>
                    </label>
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-between mt-6">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                            class="text-sm text-purple-400 hover:text-purple-300 transition">
                            Forgot your password?
                        </a>
                    @endif
                    <button type="submit"
                        class="bg-purple-600 hover:bg-purple-700 text-white font-semibold px-6 py-2 rounded-lg transition">
                        Log in
                    </button>
                </div>

                {{-- Register Link --}}
                <p class="text-center text-sm text-gray-400 mt-6">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="text-purple-400 hover:text-purple-300 transition">Register</a>
                </p>

            </form>
        </div>
    </div>
@endsection
