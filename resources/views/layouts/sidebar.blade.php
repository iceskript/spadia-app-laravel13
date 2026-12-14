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
            'Perjalanan Dinas' => 'admin.perjalanan-dinas.index',
            'Data Anggaran' => 'admin.kode-anggaran.index',
            'Standar Biaya' => 'admin.standar-biaya.index',
            'Pegawai' => 'admin.pegawai.index',
            'Hak Akses' => 'admin.hak-akses.index',
            'Pejabat TTD' => 'admin.pejabat-ttd.index',
        ],
        'KEUANGAN' => ['Verifikasi' => 'keuangan.verifikasi.index'],
        default => ['Perjalanan Saya' => 'user.perjalanan.index'],
    };

    $menus = ['Dashboard' => $dashboard] + $menus;
@endphp

<aside
    x-data="{ open: false }"
    x-on:toggle-sidebar.window="open = !open"
    :class="{ '!translate-x-0': open }"
    class="fixed inset-y-0 left-0 z-50 flex w-[240px] shrink-0 -translate-x-full flex-col bg-[#0F172A] text-slate-200 transition-transform sm:static sm:translate-x-0"
>
    <div class="flex h-16 items-center justify-between border-b border-slate-700 px-4">
        <a href="{{ route($dashboard) }}" class="text-lg font-bold text-white">SPADIA</a>
        <button type="button" @click="open = false" class="text-slate-400 sm:hidden">Tutup</button>
    </div>

    <nav class="flex-1 space-y-1 overflow-y-auto p-3">
        @foreach ($menus as $label => $name)
            @if (Route::has($name))
                <a href="{{ route($name) }}"
                   class="block rounded-sm px-3 py-2 text-sm font-medium {{ request()->routeIs($name) ? 'bg-white text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    {{ $label }}
                </a>
            @else
                <span class="block cursor-not-allowed px-3 py-2 text-sm text-slate-500">{{ $label }}</span>
            @endif
        @endforeach
    </nav>

    <div class="border-t border-slate-700 p-4">
        <div class="text-sm font-semibold text-white">{{ $user->nama }}</div>
        <div class="mb-3 text-xs text-slate-400">{{ $role }}</div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full rounded-sm border border-slate-600 px-3 py-2 text-left text-sm hover:bg-slate-800">
                Keluar
            </button>
        </form>
    </div>
</aside>