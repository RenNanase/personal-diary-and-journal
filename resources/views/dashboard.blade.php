@extends('layouts.app')
@section('content')

<div class="min-h-screen bg-gray-100 flex flex-col py-6 px-4 md:px-8">

    <!-- Header Section -->
    <div class="flex justify-between items-center w-full max-w-7xl mx-auto mb-6">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800">
                Welcome, {{ Auth::user()->name ?? 'User' }}!
            </h1>
            <p class="text-sm md:text-lg text-gray-500 mt-1">
                Here’s your personal dashboard. What would you like to do today?
            </p>
        </div>

        <!-- Logout Button -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="inline-flex items-center px-3 py-2 bg-white text-red-500 rounded-lg shadow hover:bg-red-50 font-medium border border-gray-200 text-sm">
                <svg class="w-5 h-5 mr-1 text-red-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H7a2 2 0 01-2-2V7a2 2 0 012-2h4a2 2 0 012 2v1" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Log Out
            </button>
        </form>
    </div>

    <!-- Bento Grid -->
    <div class="grid grid-cols-1 md:grid-cols-6 grid-rows-6 gap-6 w-full max-w-7xl mx-auto">

        <!-- Planner Card with Modal Trigger -->
<div x-data="{ open: false }" class="col-span-1 md:col-span-3 row-span-2 bg-white rounded-2xl shadow-lg p-6 flex flex-col justify-between">
    <div>
        <div class="text-2xl font-bold text-pink-500 mb-2">Planner</div>
        <div class="text-gray-600 mb-4">Organize your tasks and schedule here.</div>
        <button @click="open = true"
            class="px-4 py-2 bg-pink-100 text-pink-600 rounded-lg font-medium hover:bg-pink-200 transition">
            Choose Planner
        </button>
    </div>
    <!-- Reusable Modal Component -->
    <x-modal-card :show="'open'" :close="'open = false'" title="Select a Planner Template">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <a href="{{ route('daily-planner.index')}}" class="block p-4 bg-pink-50 rounded-lg hover:bg-pink-100 transition border border-pink-100">
                <div class="font-semibold text-pink-600 mb-1">Daily Planner</div>
                <div class="text-xs text-gray-500">Plan your day in detail.</div>
            </a>
            <a href="#" class="block p-4 bg-pink-50 rounded-lg hover:bg-pink-100 transition border border-pink-100">
                <div class="font-semibold text-pink-600 mb-1">Weekly Planner</div>
                <div class="text-xs text-gray-500">Organize your week at a glance.</div>
            </a>
            <a href="#" class="block p-4 bg-pink-50 rounded-lg hover:bg-pink-100 transition border border-pink-100">
                <div class="font-semibold text-pink-600 mb-1">Monthly Planner</div>
                <div class="text-xs text-gray-500">Set your monthly goals and tasks.</div>
            </a>
            <a href="#" class="block p-4 bg-pink-50 rounded-lg hover:bg-pink-100 transition border border-pink-100">
                <div class="font-semibold text-pink-600 mb-1">Brain Dump</div>
                <div class="text-xs text-gray-500">Jot down all your ideas freely.</div>
            </a>
        </div>
    </x-modal-card>
</div>

        <!-- Diary -->
        <div class="col-span-1 md:col-span-3 row-span-2 bg-white rounded-2xl shadow-lg p-6 flex flex-col justify-between">
            <div class="text-2xl font-bold text-blue-500 mb-2">Diary</div>
            <div class="text-gray-600 flex-1">Write your daily thoughts and experiences.</div>
            <a href="#" class="mt-4 inline-block px-4 py-2 bg-blue-100 text-blue-600 rounded-lg font-medium hover:bg-blue-200 transition">Open Diary</a>
        </div>

        <!-- Gallery -->
        <div class="col-span-1 md:col-span-2 row-span-2 bg-white rounded-2xl shadow-lg p-6 flex flex-col justify-between">
            <div class="text-2xl font-bold text-green-500 mb-2">Gallery</div>
            <div class="text-gray-600 flex-1">Browse and manage your photos.</div>
            <a href="{{ route('gallery.manga.index') }}" class="mt-4 inline-block px-4 py-2 bg-green-100 text-green-600 rounded-lg font-medium hover:bg-green-200 transition">Manga</a>
            <a href="{{ route('gallery.entertainment.index') }}" class="mt-4 inline-block px-4 py-2 bg-green-100 text-green-600 rounded-lg font-medium hover:bg-green-200 transition">Entertainment</a>
        </div>

        <!-- Journal -->
        <div class="col-span-1 md:col-span-2 row-span-2 bg-white rounded-2xl shadow-lg p-6 flex flex-col justify-between">
            <div class="text-2xl font-bold text-yellow-500 mb-2">Journal</div>
            <div class="text-gray-600 flex-1">Keep track of your progress and reflections.</div>
            <a href="#" class="mt-4 inline-block px-4 py-2 bg-yellow-100 text-yellow-600 rounded-lg font-medium hover:bg-yellow-200 transition">Open Journal</a>
        </div>

        <!-- Notes -->
        <div class="col-span-1 md:col-span-2 row-span-2 bg-white rounded-2xl shadow-lg p-6 flex flex-col justify-between">
            <div class="text-2xl font-bold text-purple-500 mb-2">Quick Notes</div>
            <div class="text-gray-600 flex-1">Jot down ideas and reminders instantly.</div>
            <a href="#" class="mt-4 inline-block px-4 py-2 bg-purple-100 text-purple-600 rounded-lg font-medium hover:bg-purple-200 transition">Open Notes</a>
        </div>

        <!-- Quotes -->
        <div class="col-span-1 md:col-span-2 row-span-2 bg-white rounded-2xl shadow-lg p-6 flex flex-col justify-between">
            <div class="text-2xl font-bold text-purple-500 mb-2">Quotes</div>
            <div class="text-gray-600 flex-1">Jot down ideas and reminders instantly.</div>
            <a href="#" class="mt-4 inline-block px-4 py-2 bg--100 text-purple-600 rounded-lg font-medium hover:bg-purple-200 transition">Open Notes</a>
        </div>

         <!-- What You Learn ? -->
         <div class="col-span-1 md:col-span-4 row-span-2 bg-white rounded-2xl shadow-lg p-6 flex flex-col justify-between">
            <div class="text-2xl font-bold text-purple-500 mb-2">What You Have Learn ?</div>
            <div class="text-gray-600 flex-1">Jot down ideas and reminders instantly.</div>
            <a href="#" class="mt-4 inline-block px-4 py-2 bg-lime-100 text-lime-600 rounded-lg font-medium hover:bg-lime-200 transition">Open Notes</a>
        </div>
    </div>

</div>

@endsection
