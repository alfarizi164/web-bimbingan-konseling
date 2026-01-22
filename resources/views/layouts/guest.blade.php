<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Bimbingan Konseling ULBI') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        {{-- BACKGROUND GRADASI BIRU TUA --}}
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-blue-900 to-blue-800 relative overflow-hidden">
            
            {{-- Dekorasi Latar Belakang --}}
            <div class="absolute top-0 left-0 w-64 h-64 bg-white opacity-5 rounded-full -translate-x-1/2 -translate-y-1/2"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-orange-500 opacity-10 rounded-full translate-x-1/3 translate-y-1/3"></div>

            {{-- LOGO AREA --}}
            <div class="mb-6 z-10 text-center">
                <a href="/" class="flex flex-col items-center gap-3 group">
                    
                    {{-- GAMBAR LOGO ULBI --}}
                    <img src="{{ asset('images/logo_ulbi.png') }}" 
                         alt="Logo ULBI" 
                         class="w-32 h-auto drop-shadow-xl transition transform group-hover:scale-105 duration-300"
                         onerror="this.style.display='none'; document.getElementById('fallback-logo').style.display='flex';">
                    
                    <div id="fallback-logo" class="w-20 h-20 bg-orange-500 rounded-2xl items-center justify-center text-white text-5xl font-extrabold shadow-lg transition transform group-hover:scale-110 duration-300" style="display: none;">
                        U
                    </div>

                    <div class="text-white mt-2">
                        {{-- UPDATE: Teks Berubah --}}
                        <h1 class="text-2xl sm:text-3xl font-bold tracking-wider drop-shadow-md">BIMBINGAN KONSELING</h1>
                        <p class="text-blue-200 text-xs uppercase tracking-widest mt-1 font-semibold">Universitas Logistik & Bisnis Internasional</p>
                    </div>
                </a>
            </div>

            {{-- KARTU FORM --}}
            <div class="w-full sm:max-w-md mt-4 px-8 py-8 bg-white shadow-2xl overflow-hidden sm:rounded-2xl z-10 border-t-4 border-orange-500 relative">
                {{ $slot }}
            </div>

            {{-- FOOTER KECIL --}}
            <div class="mt-8 text-blue-200 text-sm z-10 opacity-70 font-light">
                &copy; {{ date('Y') }} Universitas Logistik & Bisnis Internasional (ULBI).
            </div>
        </div>
    </body>
</html>