@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-pink-50 to-blue-50 flex flex-col py-8 px-2 md:px-8">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-3xl font-extrabold mb-8 text-center text-pink-600 tracking-tight drop-shadow">Create Daily Planner</h2>
        <form method="POST" action="{{ route('daily-planner.store') }}" class="space-y-10">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 gap-y-10">
                <!-- Card 1: Main Info -->
                <div class="col-span-1 md:col-span-1 bg-white rounded-3xl shadow-2xl p-8 border border-pink-100 flex flex-col gap-6">
                    <h3 class="text-lg font-bold text-pink-500 mb-2">Today's Overview</h3>
                    <div class="space-y-2">
                        <label for="date" class="block text-pink-700 font-semibold">Date</label>
                        <input type="date" name="date" id="date" class="w-full border-2 border-pink-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-pink-300 focus:border-pink-400 transition placeholder-pink-300" required>
                    </div>
                    <div class="space-y-2">
                        <label for="tif" class="block text-pink-700 font-semibold">Today I feel</label>
                        <input type="text" name="tif" id="tif" class="w-full border-2 border-pink-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-pink-300 focus:border-pink-400 transition placeholder-pink-300" placeholder="e.g. Happy, Tired, Motivated">
                    </div>
                    <div class="space-y-2">
                        <label for="ryd" class="block text-pink-700 font-semibold">Rate your day</label>
                        <input type="number" name="ryd" id="ryd" min="1" max="10" class="w-full border-2 border-pink-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-pink-300 focus:border-pink-400 transition placeholder-pink-300" placeholder="1-10">
                    </div>
                    <div class="space-y-2">
                        <label for="stress_level" class="block text-pink-700 font-semibold">Stress Level</label>
                        <select name="stress_level" id="stress_level" class="w-full border-2 border-pink-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-pink-300 focus:border-pink-400 transition placeholder-pink-300">
                            <option value="">Select</option>
                            <option value="Low">Low</option>
                            <option value="Medium">Medium</option>
                            <option value="High">High</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label for="tst" class="block text-pink-700 font-semibold">Today's Sleep Time (hours)</label>
                        <input type="number" name="tst" id="tst" min="0" max="24" step="0.1" class="w-full border-2 border-pink-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-pink-300 focus:border-pink-400 transition placeholder-pink-300" placeholder="e.g. 7.5">
                    </div>
                </div>
                <!-- Card 2: Tasks & Notes -->
                <div class="col-span-1 md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-8 gap-y-10">
                    <div class="space-y-8">
                        <div class="bg-white rounded-3xl shadow-2xl p-8 border border-blue-100 flex flex-col">
                            <h3 class="text-lg font-bold text-blue-500 mb-2">What Happened Today?</h3>
                            <textarea name="wht" id="wht" rows="4" class="w-full border-2 border-blue-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-300 focus:border-blue-400 transition placeholder-blue-300 resize-none bg-blue-50 text-gray-800" placeholder="What happened today?">{{ old('wht') }}</textarea>
                        </div>
                        <div class="bg-white rounded-3xl shadow-2xl p-8 border border-green-100 flex flex-col">
                            <h3 class="text-lg font-bold text-green-500 mb-2">Today I Accomplished</h3>
                            <textarea name="tia" id="tia" rows="4" class="w-full border-2 border-green-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-300 focus:border-green-400 transition placeholder-green-300 resize-none bg-green-50 text-gray-800" placeholder="What have you accomplished?">{{ old('tia') }}</textarea>
                        </div>
                        <div class="bg-white rounded-3xl shadow-2xl p-8 border border-red-100 flex flex-col">
                            <h3 class="text-lg font-bold text-red-500 mb-2">What Made Me Angry?</h3>
                            <textarea name="wmma" id="wmma" rows="4" class="w-full border-2 border-red-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-red-300 focus:border-red-400 transition placeholder-red-300 resize-none bg-red-50 text-gray-800" placeholder="What made you angry?">{{ old('wmma') }}</textarea>
                        </div>
                        <div class="bg-white rounded-3xl shadow-2xl p-8 border border-cyan-100 flex flex-col">
                            <h3 class="text-lg font-bold text-cyan-500 mb-2">What I Ate Today?</h3>
                            <textarea name="ta" id="ta" rows="4" class="w-full border-2 border-cyan-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-cyan-300 focus:border-cyan-400 transition placeholder-cyan-300 resize-none bg-cyan-50 text-gray-800" placeholder="What did you eat today?">{{ old('ta') }}</textarea>
                        </div>
                    </div>
                    <div class="space-y-8">
                        <div class="bg-white rounded-3xl shadow-2xl p-8 border border-purple-100 flex flex-col">
                            <h3 class="text-lg font-bold text-purple-500 mb-2">A Moment That Felt Like Déjà Vu</h3>
                            <textarea name="silmt" id="silmt" rows="4" class="w-full border-2 border-purple-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-purple-300 focus:border-purple-400 transition placeholder-purple-300 resize-none bg-purple-50 text-gray-800" placeholder="A moment that felt like déjà vu">{{ old('silmt') }}</textarea>
                        </div>
                        <div class="bg-white rounded-3xl shadow-2xl p-8 border border-pink-100 flex flex-col">
                            <h3 class="text-lg font-bold text-pink-400 mb-2">Micro-Win of the Day</h3>
                            <textarea name="grateful_for" id="grateful_for" rows="4" class="w-full border-2 border-pink-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pink-300 focus:border-pink-400 transition placeholder-pink-300 resize-none bg-pink-50 text-gray-800" placeholder="Micro-Win of the Day">{{ old('grateful_for') }}</textarea>
                        </div>
                        <div class="bg-white rounded-3xl shadow-2xl p-8 border border-pink-100 flex flex-col">
                            <h3 class="text-lg font-bold text-pink-400 mb-2">Reflections</h3>
                            <textarea name="reflections" id="reflections" rows="4" class="w-full border-2 border-pink-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pink-300 focus:border-pink-400 transition placeholder-pink-300 resize-none bg-pink-50 text-gray-800" placeholder="What are your reflections?">{{ old('reflections') }}</textarea>
                        </div>
                        <div class="bg-white rounded-3xl shadow-2xl p-8 border border-pink-100 flex flex-col">
                            <h3 class="text-lg font-bold text-pink-400 mb-2">If future me showed up tonight, what would they say?</h3>
                            <textarea name="future_me" id="future_me" rows="4" class="w-full border-2 border-pink-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pink-300 focus:border-pink-400 transition placeholder-pink-300 resize-none bg-pink-50 text-gray-800" placeholder="If future me showed up tonight, what would they say?">{{ old('future_me') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-10 text-right">
                <button type="submit" class="px-8 py-3 bg-pink-500 text-white rounded-full shadow-lg font-bold text-lg hover:bg-pink-600 transition focus:outline-none focus:ring-2 focus:ring-pink-300">Save Planner</button>
            </div>
        </form>
    </div>
</div>
@endsection
