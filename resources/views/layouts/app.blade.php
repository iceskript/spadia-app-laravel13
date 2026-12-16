<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $headerTitle ?? 'SPADIA' }} | BPS Provinsi Kalimantan Timur</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('Logo BPS.svg') }}">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="app-shell bg-slate-50 font-sans antialiased">
        <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-white focus:px-4 focus:py-3 focus:text-slate-900 focus:shadow-lg">
            Lewati navigasi
        </a>
        <div class="flex min-h-screen" x-data="{ sidebarOpen: false }">
            @include('layouts.sidebar')

            <div class="flex min-w-0 flex-1 flex-col">
                <header class="flex items-center justify-between border-b border-slate-200 bg-white px-4 py-3 sm:px-7">
                    <div class="flex items-center gap-3">
                        <button type="button" @click="sidebarOpen = true"
                                class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 sm:hidden"
                                aria-label="Buka navigasi">
                            <svg aria-hidden="true" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <h1 class="text-lg font-semibold tracking-tight text-slate-900">{{ $headerTitle ?? 'Dashboard' }}</h1>
                    </div>

                    <div class="flex items-center gap-3">
                        @php
                            $unreadNotifications = Auth::user()->unreadNotifications()->latest()->limit(5)->get();
                            $unreadNotificationCount = Auth::user()->unreadNotifications()->count();
                        @endphp
                        <div class="relative">
                            <button type="button" popovertarget="notifications-popover"
                                    aria-controls="notifications-popover"
                                    class="relative inline-flex min-h-11 min-w-11 items-center justify-center rounded-xl text-slate-600 hover:bg-slate-100"
                                    aria-label="Notifikasi, {{ $unreadNotificationCount }} belum dibaca">
                                <svg aria-hidden="true" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-4-5.7V4a2 2 0 00-4 0v1.3A6 6 0 006 11v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0m6 0H9"/>
                                </svg>
                                @if ($unreadNotificationCount)
                                    <span class="absolute right-1 top-1 min-w-4 rounded-full bg-rose-600 px-1 text-center text-[10px] font-bold leading-4 text-white">
                                        {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                                    </span>
                                @endif
                            </button>
                            <div id="notifications-popover" popover class="m-0 w-[min(22rem,calc(100vw-2rem))] rounded-2xl border border-slate-200 bg-white p-0 shadow-xl">
                                <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                                    <h2 class="font-semibold text-slate-900">Notifikasi</h2>
                                    <span class="text-xs text-slate-500">{{ $unreadNotificationCount }} belum dibaca</span>
                                </div>
                                <ul class="max-h-96 divide-y divide-slate-100 overflow-y-auto">
                                    @forelse ($unreadNotifications as $notification)
                                        <li class="px-4 py-3">
                                            <p class="text-sm text-slate-700">{{ $notification->data['message'] ?? 'Notifikasi baru' }}</p>
                                            <form method="POST" action="{{ route('notifications.read', $notification->id) }}" class="mt-2">
                                                @csrf
                                <button type="submit" class="text-xs font-semibold text-slate-700 hover:text-slate-950">
                                                    Tandai dibaca
                                                </button>
                                            </form>
                                        </li>
                                    @empty
                                        <li class="px-4 py-7 text-center text-sm text-slate-500">Tidak ada notifikasi baru.</li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>

                        <div class="relative border-l border-slate-200 pl-3 sm:pl-4">
                            <button type="button" popovertarget="profile-popover" aria-controls="profile-popover" aria-label="Profil {{ Auth::user()->nama }}"
                                    class="flex min-h-11 items-center gap-2 rounded-lg px-2 text-left transition-colors hover:bg-slate-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-700 sm:gap-3">
                                @if (Auth::user()->avatar_path)
                                    <img src="{{ route('profile.photo') }}" alt="" class="h-9 w-9 shrink-0 rounded-full object-cover ring-1 ring-slate-200">
                                @else
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 text-sm font-semibold text-slate-700">
                                        {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
                                    </span>
                                @endif
                                <span class="hidden sm:block">
                                    <span class="block text-sm font-semibold text-slate-900">{{ Auth::user()->nama }}</span>
                                    <span class="block text-xs text-slate-500">{{ Auth::user()->role->value }}</span>
                                </span>
                                <svg aria-hidden="true" class="hidden h-4 w-4 text-slate-500 sm:block" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
                            </button>
                            <div id="profile-popover" popover class="w-56 rounded-xl border border-slate-200 bg-white p-1 shadow-lg">
                                <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2.5 text-sm text-slate-700 hover:bg-slate-50">Profil saya</a>
                                <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-100 pt-1">
                                    @csrf
                                    <button type="submit" class="w-full rounded-lg px-3 py-2.5 text-left text-sm font-medium text-slate-700 hover:bg-slate-50">Keluar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </header>

                @isset($header)
                    <div class="border-b border-slate-100 bg-white px-4 py-4 sm:px-7">{{ $header }}</div>
                @endisset

                <main id="main-content" class="flex-1 p-4 sm:p-7">
                    <div class="mx-auto max-w-7xl">
                        @php
                            $flashTypes = [
                                'success' => 'border-green-200 bg-green-50 text-green-900',
                                'error' => 'border-red-200 bg-red-50 text-red-900',
                                'warning' => 'border-amber-200 bg-amber-50 text-amber-900',
                            ];
                        @endphp
                        @foreach ($flashTypes as $type => $classes)
                            @if (session($type))
                                <div class="toast mb-5 flex items-start justify-between gap-4 rounded-xl border px-4 py-3 text-sm {{ $classes }}"
                                     data-toast role="status" aria-live="polite">
                                    <p>{{ session($type) }}</p>
                                    <button type="button" data-toast-close class="min-h-6 min-w-6 font-bold" aria-label="Tutup notifikasi">×</button>
                                </div>
                            @endif
                        @endforeach
                        @if ($errors->any())
                            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900" role="alert">
                                <p class="font-semibold">Periksa kembali isian berikut:</p>
                                <ul class="mt-1 list-inside list-disc">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        {{ $slot }}
                    </div>
                </main>
            </div>

            <div x-cloak x-show="sidebarOpen" x-transition.opacity
                 class="fixed inset-0 z-40 bg-slate-950/50 sm:hidden"
                 @click="sidebarOpen = false"></div>
        </div>
        <dialog id="confirm-dialog" class="w-[min(92vw,28rem)] rounded-2xl border-0 p-0 shadow-2xl" aria-labelledby="confirm-dialog-title">
            <div class="space-y-5 p-6">
                <div><h2 id="confirm-dialog-title" class="text-lg font-bold text-slate-900">Konfirmasi tindakan</h2><p id="confirm-dialog-message" class="mt-2 text-sm leading-6 text-slate-600"></p></div>
                <div class="flex justify-end gap-3"><button type="button" data-confirm-cancel class="min-h-11 rounded-xl border border-slate-300 px-4 text-sm font-semibold text-slate-700">Tidak</button><button type="button" data-confirm-accept class="min-h-11 rounded-xl bg-slate-900 px-4 text-sm font-semibold text-white">Ya, lanjutkan</button></div>
            </div>
        </dialog>
    </body>
</html>
