<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-g">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif


            {{-- =============================================================== --}}
            {{-- BAGIAN KUNCI UNTUK NOTIFIKASI SUKSES GLOBAL --}}
            {{-- =============================================================== --}}
            @if (session('success'))
                {{-- Menggunakan Alpine.js (bawaan Breeze) untuk kontrol --}}
                <div x-data="{ show: true }" 
                     x-show="show" 
                     x-transition 
                     x-init="setTimeout(() => show = false, 4000)" {{-- Notifikasi akan hilang setelah 4 detik --}}
                     class="max-w-7xl mx-auto sm:px-6 lg:px-8 pt-4"
                     role="alert">
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-800 p-4 rounded-md shadow-md flex justify-between items-center">
                        {{-- Menampilkan pesan dari session --}}
                        <span>{{ session('success') }}</span>
                        
                        {{-- Tombol untuk menutup notifikasi secara manual --}}
                        <button @click="show = false" class="text-green-800 hover:text-green-900">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                </div>
            @endif
            {{-- =============================================================== --}}
            {{-- AKHIR DARI BAGIAN NOTIFIKASI --}}
            {{-- =============================================================== --}}


            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
