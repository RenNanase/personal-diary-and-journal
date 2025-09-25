@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-pink-50 to-blue-50 flex flex-col py-8 px-2 md:px-8" x-data="{ showImage: false, imageUrl: '' }">
    <div class="relative mb-8">
        <h2 class="text-3xl font-extrabold text-center text-pink-600 tracking-tight drop-shadow">Your Entertainment</h2>
        <a href="{{ route('dashboard') }}" class="absolute top-0 right-0 p-2 text-pink-500 hover:text-blue-600 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
        </a>
    </div>
    <div class="flex justify-center mb-6">
        <a href="{{ route('gallery.entertainment.create') }}" class="px-6 py-2 bg-pink-500 text-white rounded-full shadow-lg font-semibold hover:bg-pink-600 transition focus:outline-none focus:ring-2 focus:ring-pink-300">+ Add New</a>
    </div>

    <!-- Place this modal just inside your main x-data div, outside the loop -->
    <div
        x-show="showImage"
        style="display: none;"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-70"
        @click.away="showImage = false"
        @open-image.window="showImage = true; imageUrl = $event.detail"
    >
        <div class="relative">
            <button @click="showImage = false" class="absolute top-2 right-2 bg-white rounded-full p-1 shadow hover:bg-pink-100 focus:outline-none">
                <svg class="w-6 h-6 text-pink-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <img :src="imageUrl" class="max-w-[90vw] max-h-[80vh] rounded-xl shadow-2xl border-4 border-white" alt="Manga Picture Preview">
        </div>
    </div>

    <ul class="space-y-4 max-w-2xl mx-auto">
        @forelse($entertainment as $entertainment)
            <li x-data="{ open: false }" @close-manga-modal.window="open = false" class="relative">
                <button @click="open = true"
                    class="w-full text-left px-8 py-5 bg-white rounded-2xl shadow-md hover:bg-pink-100/60 transition flex items-center justify-between group focus:outline-none focus:ring-2 focus:ring-pink-300"
                >
                    <span class="font-semibold text-lg text-pink-700 group-hover:underline flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                          </svg>

                        {{ $entertainment->title }}
                    </span>
                    <svg class="w-5 h-5 text-pink-400 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>
                <x-daily-planner-modal-card :show="'open'" :close="'open = false'" :title="'Entertainment for ' . $entertainment->title">
                    <div class="divide-y divide-pink-100">
                        <section class="pb-4">
                            <div class="flex flex-wrap gap-4 mb-2">
                                <div class="bg-pink-50 rounded-lg px-3 py-1 text-pink-700 text-sm font-medium flex items-center gap-1"><span class="font-semibold">Title:</span> {{ $entertainment->title }}</div>
                                <div class="bg-blue-50 rounded-lg px-3 py-1 text-blue-700 text-sm font-medium flex items-center gap-1"><span class="font-semibold">Rating:</span> {{ $entertainment->rating }}/10</div>
                                <div class="bg-yellow-50 rounded-lg px-3 py-1 text-yellow-700 text-sm font-medium flex items-center gap-1"><span class="font-semibold">Total Episode:</span> {{ $entertainment->total_episode }}</div>
                                <div class="bg-green-50 rounded-lg px-3 py-1 text-green-700 text-sm font-medium flex items-center gap-1"><span class="font-semibold">Current Episodes:</span> {{ $entertainment->current_episodes }}</div>
                            </div>
                        </section>
                        <section class="py-4 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h3 class="font-bold text-pink-500 mb-1 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20M4 19.5V6.5A2.5 2.5 0 0 1 6.5 4H20v13m-16 2.5V6.5m0 13V19.5z"/>
                                    </svg>
                                    Sinopsis
                                </h3>
                                <p class="text-gray-700 whitespace-pre-line">{{ $entertainment->sinopsis }}</p>
                            </div>
                            <div>
                                <h3 class="font-bold text-green-500 mb-1">Comment</h3>
                                <p class="text-gray-700 whitespace-pre-line">{{ $entertainment->comment }}</p>
                            </div>
                            <div>
                                <h3 class="font-bold text-red-500 mb-1">Picture</h3>
                                @if($entertainment->picture)
                                    <img
                                        src="{{ asset('storage/' . $entertainment->picture) }}"
                                        alt="Manga Picture"
                                        class="w-32 h-auto rounded shadow cursor-pointer transition hover:scale-105"
                                        @click="$dispatch('open-image', '{{ asset('storage/' . $entertainment->picture) }}'); $dispatch('close-manga-modal')"
                                    />
                                @else
                                    <p class="text-gray-700 whitespace-pre-line">No picture uploaded.</p>
                                @endif
                            </div>

                        </section>
                    </div>
                </x-daily-planner-modal-card>
            </li>
        @empty
            <li class="text-gray-500 text-center">No entertainment found. Start by creating one!</li>
        @endforelse
    </ul>
</div>
@endsection
