@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md p-8 space-y-8 bg-white rounded-2xl shadow-xl">
        <div class="flex flex-col items-center">
            <!-- Logo or App Name -->
            <svg class="w-16 h-16 mb-2 text-pink-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="#ffc4c4"/>
                <path d="M8 12l2 2 4-4" stroke="#553f3f" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <h2 class="mt-2 text-2xl font-bold text-gray-800">Welcome Back</h2>
            <p class="text-sm text-gray-500">Sign in to your account</p>
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div class="mb-4 text-sm text-green-600">
                {{ session('status') }}
            </div>
        @endif

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="mb-4">
                <ul class="text-sm text-red-600 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium">Email</label>
                <x-pink-input id="email" name="email" type="email" required autofocus placeholder="you@gmail.com" value="{{ old('email') }}" />
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <x-pink-input id="password" name="password" type="password" required placeholder="••••••••" />
            </div>
            <div class="flex items-center justify-between">
                <label class="flex items-center">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-pink-500 shadow-sm focus:ring-pink-400">
                    <span class="ml-2 text-sm text-gray-600">Remember me</span>
                </label>
                <a href="{{ route('password.request') }}" class="text-sm text-pink-500 hover:underline">Forgot password?</a>
            </div>
            <button type="submit"
                class="w-full py-2 px-4 bg-pink-400 hover:bg-pink-500 text-white font-semibold rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-pink-400  transition">
                Login
            </button>
        </form>
        <div class="text-center text-sm text-gray-500">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-pink-500 hover:underline">Sign up</a>
        </div>
    </div>
</div>
@endsection
