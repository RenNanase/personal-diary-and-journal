@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-pink-50 to-blue-50 flex flex-col py-8 px-2 md:px-8">
    <div class="relative mb-8">
        <h2 class="text-3xl font-extrabold text-center text-pink-600 tracking-tight drop-shadow">Your Daily Planners</h2>
        <a href="{{ route('dashboard') }}" class="absolute top-0 right-0 p-2 text-pink-500 hover:text-pink-600 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
        </a>
    </div>
    <div class="flex justify-center mb-6">
        <a href="{{ route('daily-planner.create') }}" class="px-6 py-2 bg-pink-500 text-white rounded-full shadow-lg font-semibold hover:bg-pink-600 transition focus:outline-none focus:ring-2 focus:ring-pink-300">+ Add New</a>
    </div>
    <ul class="space-y-4 max-w-2xl mx-auto">
        @forelse($planners as $planner)
            <li x-data="{ open: false }" class="relative">
                <button @click="open = true"
                    class="w-full text-left px-8 py-5 bg-white rounded-2xl shadow-md hover:bg-pink-100/60 transition flex items-center justify-between group focus:outline-none focus:ring-2 focus:ring-pink-300"
                >
                    <span class="font-semibold text-lg text-pink-700 group-hover:underline flex items-center gap-2">
                        <svg class="w-6 h-6 text-pink-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        {{ \Carbon\Carbon::parse($planner->date)->format('F j, Y') }}
                    </span>
                    <svg class="w-5 h-5 text-pink-400 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>
                <x-daily-planner-modal-card :show="'open'" :close="'open = false'" :title="'Planner for ' . \Carbon\Carbon::parse($planner->date)->format('F j, Y')">
                    <div class="divide-y divide-pink-100">
                        <section class="pb-4">
                            <div class="flex flex-wrap gap-4 mb-2">
                                <div class="bg-pink-50 rounded-lg px-3 py-1 text-pink-700 text-sm font-medium flex items-center gap-1"><span class="font-semibold">Today I feel:</span> {{ $planner->tif }}</div>
                                <div class="bg-blue-50 rounded-lg px-3 py-1 text-blue-700 text-sm font-medium flex items-center gap-1"><span class="font-semibold">Rate:</span> {{ $planner->ryd }}/10</div>
                                <div class="bg-yellow-50 rounded-lg px-3 py-1 text-yellow-700 text-sm font-medium flex items-center gap-1"><span class="font-semibold">Stress:</span> {{ $planner->stress_level }}</div>
                                <div class="bg-green-50 rounded-lg px-3 py-1 text-green-700 text-sm font-medium flex items-center gap-1"><span class="font-semibold">Sleep:</span> {{ $planner->tst }}h</div>
                            </div>
                        </section>
                        <section class="py-4 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h3 class="font-bold text-pink-500 mb-1 flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3z"/></svg> What Happened Today?</h3>
                                <p class="text-gray-700 whitespace-pre-line">{{ $planner->wht }}</p>
                            </div>
                            <div>
                                <h3 class="font-bold text-green-500 mb-1">Accomplished</h3>
                                <p class="text-gray-700 whitespace-pre-line">{{ $planner->tia }}</p>
                            </div>
                            <div>
                                <h3 class="font-bold text-red-500 mb-1">What made me angry?</h3>
                                <p class="text-gray-700 whitespace-pre-line">{{ $planner->wmma }}</p>
                            </div>
                            <div>
                                <h3 class="font-bold text-cyan-500 mb-1">What I eat today?</h3>
                                <p class="text-gray-700 whitespace-pre-line">{{ $planner->ta }}</p>
                            </div>
                            <div>
                                <h3 class="font-bold text-purple-500 mb-1">A moment that felt like déjà vu</h3>
                                <p class="text-gray-700 whitespace-pre-line">{{ $planner->silmt }}</p>
                            </div>
                            <div>
                                <h3 class="font-bold text-yellow-500 mb-1">Micro-Win of the Day</h3>
                                <p class="text-gray-700 whitespace-pre-line">{{ $planner->grateful_for }}</p>
                            </div>
                            <div class="md:col-span-2">
                                <h3 class="font-bold text-blue-500 mb-1">Reflections</h3>
                                <p class="text-gray-700 whitespace-pre-line">{{ $planner->reflections }}</p>
                            </div>
                        </section>
                    </div>
                </x-daily-planner-modal-card>
            </li>
        @empty
            <li class="text-gray-500 text-center">No planners found. Start by creating one!</li>
        @endforelse
    </ul>
</div>
@endsection
