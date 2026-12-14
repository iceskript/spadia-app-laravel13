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
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-50 x-data="{ sidebarOpen: false }">
        <div class="flex min-h-screen">
            <!-- Sidebar -->
            @include('layouts.sidebar')

            <!-- Main Content -->
            <div class="flex-1 flex flex-col min-w-0">
                <!-- Top Bar -->
                <header class="bg-white border-b border-slate-200 px-6 py-4 flex items-center justify-between sm:px-8 lg:px-10">
                    <div class="flex items-center gap-3">
                        <button
                            @click="sidebarOpen = ! sidebarOpen"
                            class="text-slate-600 hover:text-slate-900 sm:hidden rounded-lg p-2 hover:bg-slate-100 transition-colors"
                            aria-label="Toggle sidebar"
                        >
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <h1 class="text-lg font-semibold text-slate-900 tracking-tight">{{ $headerTitle ?? __('Dashboard') }}</h1>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="hidden sm:flex items-center gap-3 px-4 py-2 bg-slate-50 rounded-xl border border-slate-200">
                            <div>
                                <div class="text-sm font-medium text-slate-900">{{ Auth::user()->nama }}</div>
                                <div class="text-xs text-slate-500 capitalize">{{ Auth::user()->role }}</div>
                            </div>
                            <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 text-sm font-medium">
                                {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
                            </div>
                        </div>

                        <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                            @csrf
                            <button type="submit"
                                class="text-sm font-medium text-slate-600 hover:bg-red-500/10 hover:text-red-700 px-3 py-2 rounded-lg transition-colors"
                            >
                                {{ __('Keluar') }}
                            </button>
                        </form>

                        <button
                            @click="sidebarOpen = false"
                            class="text-slate-600 hover:text-slate-900 sm:hidden rounded-lg p-2 hover:bg-slate-100 transition-colors"
                            aria-label="Close sidebar"
                        >
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </header>

                <!-- Page Heading -->
                @isset($header)
                    <header class="bg-white border-b border-slate-100 px-6 py-4 sm:px-8 lg:px-10">
                        <div class="max-w-7xl mx-auto">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main class="flex-1 p-6 sm:p-8 lg:p-10">
                    {{ $slot }}
                </main>
            </div>
        </div>

        <!-- Mobile Sidebar Overlay -->
        <div x-show="sidebarOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm sm:hidden"
             @click="sidebarOpen = false"></div>
    </body>
</html>
