<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Barang Siapa') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-b from-[#121212] via-[#0a0a0a] to-black relative overflow-hidden">
            
            <div class="absolute top-[-10%] left-[-10%] w-[600px] h-[600px] bg-brand-primary/10 rounded-full blur-[100px] pointer-events-none"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[600px] h-[600px] bg-brand-magenta/5 rounded-full blur-[100px] pointer-events-none"></div>

            <div class="relative z-10 mb-8"> <a href="/">
                    <img src="{{ asset('logo.png') }}" alt="Logo" class="w-72 h-auto drop-shadow-[0_0_20px_rgba(151,71,255,0.6)] hover:scale-110 transition-transform duration-300">
                </a>
            </div>

            <div class="relative z-10 w-full sm:max-w-md mt-2 px-8 py-10 bg-[#161616] border border-white/10 shadow-[0_0_40px_rgba(0,0,0,0.6)] overflow-hidden sm:rounded-2xl">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-violet to-brand-magenta"></div>
                
                {{ $slot }}
            </div>
        </div>
    </body>
</html>