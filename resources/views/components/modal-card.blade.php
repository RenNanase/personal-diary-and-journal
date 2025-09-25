<div
    x-show="{{ $show ?? 'open' }}"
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
        @click.away="{{ $close ?? 'open = false' }}"
        class="bg-white rounded-2xl shadow-xl p-8 w-full max-w-lg"
    >
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-gray-800">{{ $title ?? 'Modal Title' }}</h2>
            <button @click="{{ $close ?? 'open = false' }}" class="text-gray-400 hover:text-gray-600 text-2xl leading-none">&times;</button>
        </div>
        <div>
            {{ $slot }}
        </div>
        <div class="mt-6 text-right">
            <button @click="{{ $close ?? 'open = false' }}" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 transition">Cancel</button>
        </div>
    </div>
</div>

