@extends('layouts.master')

@section('content')
    <div class="space-y-6">

        {{-- Profile Information --}}
        <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
            @include('profile.partials.update-profile-information-form')
        </div>

        {{-- Update Password --}}
        <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
            @include('profile.partials.update-password-form')
        </div>

        {{-- Delete Account --}}
        <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
            @include('profile.partials.delete-user-form')
        </div>

    </div>
@endsection
