@php
    $user = Auth::user();
    $role = $user->role->value;
    $dashboard = match ($role) {
        'ADMIN' => 'dashboard.admin',
        'KEUANGAN' => 'dashboard.keuangan',
        default => 'dashboard.user',
    };
    $menus = match ($role) {
        'ADMIN' => [
            'Perjalanan Dinas' => ['route' => 'admin.perjalanan-dinas.index', 'icon' => 'M7 3.75h7.5L19.25 8.5v11.75A1.75 1.75 0 0 1 17.5 22h-10A1.75 1.75 0 0 1 5.75 20.25V5.5A1.75 1.75 0 0 1 7.5 3.75Zm7.25.5v4.5h4.5M8.5 13h7m-7 3.5h7'],
            'Verifikasi (lihat)' => ['route' => 'verifikasi.index', 'icon' => 'm9 12 2 2 4-4m3-3v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2Z'],
            'Referensi Data' => ['route' => 'admin.referensi-data.index', 'icon' => 'M4 5.75A1.75 1.75 0 0 1 5.75 4h12.5A1.75 1.75 0 0 1 20 5.75v12.5A1.75 1.75 0 0 1 18.25 20H5.75A1.75 1.75 0 0 1 4 18.25V5.75Zm4 2.75h8m-8 4h8m-8 4h5'],
        ],
        'KEUANGAN' => ['Verifikasi' => ['route' => 'verifikasi.index', 'icon' => 'm9 12 2 2 4-4m3-3v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2Z']],
        default => ['Perjalanan Saya' => ['route' => 'perjalanan-saya', 'icon' => 'M7 3.75h7.5L19.25 8.5v11.75A1.75 1.75 0 0 1 17.5 22h-10A1.75 1.75 0 0 1 5.75 20.25V5.5A1.75 1.75 0 0 1 7.5 3.75Zm7.25.5v4.5h4.5M8.5 13h7m-7 3.5h7']],
    };
    $dashboardIcon = 'M3.75 10.25 12 3.75l8.25 6.5v9A1.75 1.75 0 0 1 18.5 21h-13a1.75 1.75 0 0 1-1.75-1.75v-9ZM9 21v-7h6v7';
@endphp

<aside :class="{ '!translate-x-0': sidebarOpen }"
       class="fixed inset-y-0 left-0 z-50 flex w-[240px] shrink-0 -translate-x-full flex-col bg-[#0F172A] text-slate-200 transition-transform sm:static sm:translate-x-0">
    <div class="border-b border-slate-700 px-4 py-4">
        <a href="{{ route($dashboard) }}" class="flex items-center gap-3" aria-label="SPADIA — BPS Kalimantan Timur">
            <img src="{{ asset('Logo BPS.svg') }}" alt="Logo Badan Pusat Statistik" class="h-10 w-auto shrink-0">
            <span class="font-semibold tracking-wide text-white">SPADIA</span>
        </a>
        <p class="mt-3 text-xs leading-5 text-slate-300">Sistem Pelaporan Perjalanan Dinas<br><span class="text-slate-400">BPS Kalimantan Timur</span></p>
        <button type="button" @click="sidebarOpen = false" class="min-h-10 rounded-lg px-2 text-sm text-slate-300 hover:bg-slate-800 sm:hidden">
            Tutup
        </button>
    </div>

    <nav aria-label="Navigasi utama" class="flex-1 space-y-1 overflow-y-auto p-3">
        <a href="{{ route($dashboard) }}"
           @if (request()->routeIs($dashboard)) aria-current="page" @endif
           class="mb-1 flex min-h-11 items-center gap-3 rounded-lg border-l-2 px-3 py-2.5 text-sm font-medium transition-colors {{ request()->routeIs($dashboard) ? 'border-slate-400 bg-slate-800 text-white' : 'border-transparent text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
            <svg aria-hidden="true" class="h-[18px] w-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $dashboardIcon }}"/></svg>
            <span>Dashboard</span>
        </a>
        @foreach ($menus as $label => $menu)
            @if (Route::has($menu['route']))
                <a href="{{ route($menu['route']) }}"
                   @if (request()->routeIs($menu['route'])) aria-current="page" @endif
                   class="flex min-h-11 items-center gap-3 rounded-lg border-l-2 px-3 py-2.5 text-sm font-medium transition-colors {{ request()->routeIs($menu['route']) ? 'border-slate-400 bg-slate-800 text-white' : 'border-transparent text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                    <svg aria-hidden="true" class="h-[18px] w-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $menu['icon'] }}"/></svg>
                    <span>{{ $label }}</span>
                </a>
            @endif
        @endforeach
    </nav>

    <div class="border-t border-slate-700 px-4 py-3 text-[11px] tracking-wide text-slate-400">
        SPADIA <span aria-hidden="true">·</span> BPS Kaltim <span aria-hidden="true">·</span> v1.0
    </div>
</aside>
