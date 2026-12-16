<x-app-layout headerTitle="Referensi Data">
    @php
        $tabs = [
            'kode-anggaran' => 'Kode Anggaran',
            'standar-biaya' => 'Standar Biaya',
            'akun' => 'Manajemen Akun',
        ];
        $activeCount = match ($section) {
            'kode-anggaran' => $kodeAnggarans->total(),
            'standar-biaya' => $standarBiayas->total(),
            'akun' => $users->total(),
        };
    @endphp

    <div class="space-y-5">
        <div class="flex flex-col justify-between gap-3 border-b border-slate-200 pb-5 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-medium text-slate-600">Administrasi</p>
                <h2 class="mt-1 text-2xl font-semibold tracking-tight text-slate-950">Referensi Data</h2>
                <p class="mt-1 text-sm text-slate-600">Kelola data acuan dan akun yang digunakan dalam perjalanan dinas.</p>
            </div>
            <p class="text-sm text-slate-500"><span class="font-semibold text-slate-800">{{ number_format($activeCount) }}</span> data</p>
        </div>

        <nav aria-label="Jenis data referensi" class="-mx-1 flex gap-1 overflow-x-auto border-b border-slate-200 px-1">
            @foreach ($tabs as $key => $label)
                <a href="{{ route('admin.referensi-data.index', ['jenis' => $key]) }}"
                   @if ($section === $key) aria-current="page" @endif
                   class="-mb-px inline-flex min-h-11 shrink-0 items-center border-b-2 px-3 text-sm font-medium transition-colors {{ $section === $key ? 'border-slate-900 text-slate-950' : 'border-transparent text-slate-600 hover:border-slate-300 hover:text-slate-900' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        @switch($section)
            @case('kode-anggaran')
                @include('admin.referensi.anggaran')
                @break
            @case('standar-biaya')
                @include('admin.referensi.standar-biaya')
                @break
            @case('akun')
                @include('admin.manajemen-akun')
                @break
        @endswitch
    </div>
</x-app-layout>
