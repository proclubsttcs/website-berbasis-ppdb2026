<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }}</title>
        
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            /* Custom Scrollbar */
            ::-webkit-scrollbar { width: 6px; }
            ::-webkit-scrollbar-track { background: #f1f1f1; }
            ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
            ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        </style>
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-900">
        
        <div x-data="{ sidebarOpen: false }" class="flex h-screen overflow-hidden">
            
            <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900 bg-opacity-50 z-20 lg:hidden"></div>

            @include('layouts.sidebar')

            <div class="relative flex flex-col flex-1 lg:ml-64 overflow-y-auto overflow-x-hidden h-full">
                
                @include('layouts.topbar')

                <main class="w-full flex-grow p-4 sm:p-6">
                    @if(session('success'))
                        <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm text-sm">
                            <b>Berhasil!</b> {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm text-sm">
                            <b>Gagal!</b> {{ session('error') }}
                        </div>
                    @endif

                    {{ $slot }}
                </main>

                <footer class="bg-white text-center py-4 text-xs text-gray-400 border-t mt-auto">
                    &copy; {{ date('Y') }} MTs Ibnu Sina.
                </footer>
            </div>
        </div>
    </body>
</html>