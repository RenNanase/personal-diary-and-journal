<div
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
>
    <div
        @click.away="open = false"
        {{-- max-w-3xl md:max-w-4xl makes it wide and responsive --}}
        {{-- max-h-[90vh] and overflow-y-auto ensure the modal never gets too tall and content scrolls inside. --}}
        class="bg-white rounded-2xl shadow-xl w-full max-w-3xl md:max-w-4xl p-8 relative flex flex-col max-h-[90vh]"
    >
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold text-gray-800">{{ $title ?? 'Planner Details' }}</h2>
            <button @click="open = false" class="text-gray-400 hover:text-gray-600 text-2xl leading-none absolute top-6 right-6">&times;</button>
        </div>
        <div class="overflow-y-auto pr-2 hide-scrollbar" style="max-height: 65vh;">
            {{ $slot }}
        </div>
        <div class="mt-6 text-right">
            <button @click="open = false" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 transition">Close</button>
        </div>
    </div>
</div>
