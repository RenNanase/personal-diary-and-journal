@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-pink-50 to-blue-50 flex flex-col py-8 px-2 md:px-8">
    <h2 class="text-3xl font-extrabold mb-8 text-center text-pink-600 tracking-tight drop-shadow">Create New Entertainment</h2>
    <div class="max-w-xl mx-auto bg-white rounded-3xl shadow-2xl p-10 border border-pink-100">
        <form action="{{ route('gallery.entertainment.store') }}" method="POST" enctype="multipart/form-data" class="space-y-10">
            @csrf
            <div class="space-y-2">
                <label for="title" class="block text-pink-700 font-semibold">Title</label>
                <input type="text" name="title" id="title" class="w-full border-2 border-pink-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-pink-300 focus:border-pink-400 transition placeholder-pink-300" placeholder="Enter title" required>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 gap-y-8">
                <div class="space-y-2">
                    <label for="type" class="block text-pink-700 font-semibold">Type</label>
                    <input type="text" name="type" id="type" class="w-full border-2 border-pink-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-pink-300 focus:border-pink-400 transition placeholder-pink-300" placeholder="e.g. Movie, Series, Game">
                </div>
                <div class="space-y-2">
                    <label for="status" class="block text-pink-700 font-semibold">Status</label>
                    <input type="text" name="status" id="status" class="w-full border-2 border-pink-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-pink-300 focus:border-pink-400 transition placeholder-pink-300" placeholder="e.g. Watching, Completed">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 gap-y-8">
                <div class="space-y-2">
                    <label for="current_episode" class="block text-pink-700 font-semibold">Current Episode</label>
                    <input type="number" name="current_episode" id="current_episode" class="w-full border-2 border-pink-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-pink-300 focus:border-pink-400 transition placeholder-pink-300" placeholder="e.g. 5">
                </div>
                <div class="space-y-2">
                    <label for="total_episodes" class="block text-pink-700 font-semibold">Total Episodes</label>
                    <input type="number" name="total_episodes" id="total_episodes" class="w-full border-2 border-pink-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-pink-300 focus:border-pink-400 transition placeholder-pink-300" placeholder="e.g. 12">
                </div>
            </div>
            <div class="space-y-2">
                <label for="platform" class="block text-pink-700 font-semibold">Platform</label>
                <input type="text" name="platform" id="platform" class="w-full border-2 border-pink-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-pink-300 focus:border-pink-400 transition placeholder-pink-300" placeholder="e.g. Netflix, Steam">
            </div>
            <div class="space-y-2">
                <label for="rating" class="block text-pink-700 font-semibold">Rating <span class="text-xs text-gray-400">(out of 10)</span></label>
                <input type="number" name="rating" id="rating" step="0.1" min="0" max="10" class="w-full border-2 border-pink-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-pink-300 focus:border-pink-400 transition placeholder-pink-300" placeholder="e.g. 8.5">
            </div>
            <div class="space-y-2">
                <label for="sinopsis" class="block text-pink-700 font-semibold">Sinopsis</label>
                <textarea name="sinopsis" id="sinopsis" rows="4" class="w-full border-2 border-pink-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pink-300 focus:border-pink-400 transition placeholder-pink-300 resize-none bg-pink-50 text-gray-800" placeholder="Write a short sinopsis..."></textarea>
            </div>
            <div class="space-y-2">
                <label for="comment" class="block text-pink-700 font-semibold">Comment</label>
                <textarea name="comment" id="comment" rows="3" class="w-full border-2 border-pink-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pink-300 focus:border-pink-400 transition placeholder-pink-300 resize-none bg-pink-50 text-gray-800" placeholder="Add your comment..."></textarea>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 gap-y-8">
                <div class="space-y-2">
                    <label for="started_at" class="block text-pink-700 font-semibold">Started At</label>
                    <input type="date" name="started_at" id="started_at" class="w-full border-2 border-pink-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-pink-300 focus:border-pink-400 transition placeholder-pink-300">
                </div>
                <div class="space-y-2">
                    <label for="finished_at" class="block text-pink-700 font-semibold">Finished At</label>
                    <input type="date" name="finished_at" id="finished_at" class="w-full border-2 border-pink-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-pink-300 focus:border-pink-400 transition placeholder-pink-300">
                </div>
            </div>
            <div class="space-y-2">
                <label for="picture" class="block text-pink-700 font-semibold">Picture</label>
                <input type="file" name="picture" id="picture" class="w-full border-2 border-pink-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-pink-300 focus:border-pink-400 transition file:bg-pink-100 file:text-pink-700 file:rounded-lg file:border-0 file:py-2 file:px-4">
            </div>
            <div class="flex justify-end pt-2">
                <button type="submit" class="px-8 py-3 bg-pink-500 text-white rounded-full shadow-lg font-bold text-lg hover:bg-pink-600 transition focus:outline-none focus:ring-2 focus:ring-pink-300">Create Entertainment</button>
            </div>
        </form>
    </div>
</div>
@endsection
