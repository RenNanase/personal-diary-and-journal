<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        <script src="//unpkg.com/alpinejs" defer></script>
        <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">


            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                @yield('content')
            </main>
            <!-- Place the modal here, outside of any container divs -->
            <div
                x-data="{ showImage: false, imageUrl: '' }"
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
        </div>
    </body>
</html>
