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
    <body class="font-sans text-gray-900 antialiased">
        <main class="min-h-dvh bg-gradient-to-br from-cyan-50 via-white to-emerald-50 p-5 sm:p-8 lg:p-12">
            <div class="mx-auto grid min-h-[calc(100dvh-2.5rem)] w-full max-w-6xl overflow-hidden rounded-[2rem] border border-teal-200/80 bg-white/80 shadow-[0_2rem_6rem_rgb(13_148_136_/_0.12)] backdrop-blur-sm sm:min-h-[calc(100dvh-4rem)] lg:grid-cols-2 lg:grid-rows-[auto_1fr]">
                <header class="col-span-full px-7 pt-7 sm:px-12 sm:pt-10">
                    <a href="/" class="inline-flex items-center gap-3" aria-label="SPADIA — Sistem Pelaporan Perjalanan Dinas">
                        <img src="{{ asset('Logo BPS.svg') }}" alt="Logo BPS" class="h-10 w-auto">
                        <span class="flex flex-col leading-tight">
                            <span class="text-xl font-extrabold tracking-tight text-slate-950">SPADIA</span>
                            <span class="mt-1 text-xs font-semibold text-slate-500">Sistem Pelaporan Perjalanan Dinas</span>
                            <span class="text-xs font-medium text-slate-400">BPS Provinsi Kalimantan Timur</span>
                        </span>
                    </a>
                </header>

                <section class="login-content order-2 flex items-center justify-center p-7 sm:p-12 lg:order-3 lg:p-12 lg:pl-24">
                    <div class="w-full max-w-sm rounded-[1.5rem] border border-teal-200/80 bg-white p-6 shadow-[0_1rem_3rem_rgb(15_23_42_/_0.06)] sm:p-10">
                        {{ $slot }}
                    </div>
                </section>

                <section class="login-art-panel order-3 relative min-h-[25rem] overflow-hidden sm:min-h-[30rem] lg:order-2 lg:min-h-0" aria-label="Ilustrasi ruang kerja pelaporan">
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-br from-cyan-100/90 via-white/35 to-emerald-100/75"></div>
                    <img src="{{ asset('5291223.png') }}" alt="Ilustrasi aktivitas pengelolaan laporan dan data" class="login-art-image absolute inset-0 h-full w-full object-contain p-4 sm:p-8 lg:p-12" fetchpriority="high">
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-white/10 via-transparent to-cyan-50/20"></div>
                </section>
            </div>
        </main>
    </body>
</html>
