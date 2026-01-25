<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($title) ? $title . ' - ' . config('app.name', 'Laravel') : config('app.name', 'Laravel') }}</title>
        <link rel="icon" href="{{ asset('image/artikelku.svg') }}" type="image/svg+xml">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased bg-white">
        <div class="min-h-screen flex">
            
            {{-- Left Side - Artistic Background --}}
            <div class="hidden lg:flex lg:w-1/2 relative bg-gray-900 overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-gray-900/90 to-gray-800/80 z-10"></div>
                <img src="https://images.unsplash.com/photo-1499750310107-5fef28a66643?q=80&w=1740&auto=format&fit=crop" alt="Background" class="absolute inset-0 w-full h-full object-cover">
                
                <div class="relative z-20 w-full flex flex-col justify-center px-12 text-white">
                    <a href="/" class="flex items-center gap-3 mb-8">
                        <img src="{{ asset('image/artikelku.svg') }}" alt="Logo" class="h-10 w-auto brightness-0 invert">
                        <span class="text-3xl font-bold tracking-tight">ArtikelKu</span>
                    </a>
                    <h1 class="text-5xl font-extrabold leading-tight mb-6">
                        Share your stories,<br>inspire the world.
                    </h1>
                    <p class="text-lg text-indigo-100 max-w-md leading-relaxed">
                        Join our community of writers and readers. Discover insightful articles and share your own unique perspective.
                    </p>
                </div>

                {{-- Decorative Circles --}}
                <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-white opacity-10 rounded-full blur-3xl"></div>
                <div class="absolute top-12 right-12 w-32 h-32 bg-indigo-400 opacity-20 rounded-full blur-2xl"></div>
            </div>

            {{-- Right Side - Form --}}
            <div class="w-full lg:w-1/2 flex flex-col justify-center items-center px-6 py-12 lg:px-24 bg-gray-50">
                <div class="w-full max-w-md">
                    {{-- Mobile Logo --}}
                    <div class="lg:hidden text-center mb-8">
                        <a href="/" class="inline-flex items-center gap-2">
                            <img src="{{ asset('image/artikelku.svg') }}" alt="Logo" class="h-10 w-auto">
                            <span class="text-2xl font-bold text-gray-900">ArtikelKu</span>
                        </a>
                    </div>

                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
