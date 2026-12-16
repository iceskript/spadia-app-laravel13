<div class="space-y-6">
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['label' => 'Pagu anggaran', 'value' => \App\Support\Uang::rupiahDariSen($pagu), 'line' => 'bg-slate-400'],
            ['label' => 'Terpakai', 'value' => \App\Support\Uang::rupiahDariSen($terpakai), 'line' => 'bg-violet-500'],
            ['label' => 'Sisa pagu', 'value' => \App\Support\Uang::rupiahDariSen($sisa), 'line' => 'bg-emerald-500'],
            ['label' => 'Menunggu verifikasi', 'value' => number_format($menungguVerifikasi, 0, ',', '.'), 'line' => 'bg-amber-500'],
        ] as $card)
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">{{ $card['label'] }}</p>
                <p class="mt-3 text-2xl font-bold tracking-tight text-slate-950">{{ $card['value'] }}</p>
                <span class="mt-4 block h-1 w-12 rounded-full {{ $card['line'] }}"></span>
            </article>
        @endforeach
    </section>

    @php
        $usedPercent = $pagu > 0 ? min(100, round(($terpakai / $pagu) * 100)) : 0;
        $pendingPercent = min(100, $menungguVerifikasi * 10);
    @endphp
    <section class="grid gap-4 lg:grid-cols-[1.5fr_1fr]" aria-labelledby="statistik-heading">
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div><h2 id="statistik-heading" class="font-bold text-slate-900">Grafik statistik anggaran</h2><p class="mt-1 text-xs text-slate-500">Perbandingan pagu dan dana yang sudah terpakai.</p></div>
                <span class="rounded-full bg-violet-50 px-3 py-1 text-xs font-bold text-violet-700">{{ $usedPercent }}%</span>
            </div>
            <div class="mt-6 space-y-5">
                <div><div class="mb-2 flex justify-between text-sm"><span class="font-medium text-slate-700">Pagu anggaran</span><span class="font-semibold text-slate-900">{{ \App\Support\Uang::rupiahDariSen($pagu) }}</span></div><div class="h-3 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-slate-400" style="width: 100%"></div></div></div>
                <div><div class="mb-2 flex justify-between text-sm"><span class="font-medium text-slate-700">Pagu terpakai</span><span class="font-semibold text-violet-700">{{ \App\Support\Uang::rupiahDariSen($terpakai) }}</span></div><div class="h-3 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-violet-500" style="width: {{ $usedPercent }}%"></div></div></div>
            </div>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-4"><div><h2 class="font-bold text-slate-900">Menunggu verifikasi</h2><p class="mt-1 text-xs text-slate-500">Laporan yang perlu ditinjau keuangan.</p></div><span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700">{{ number_format($menungguVerifikasi, 0, ',', '.') }}</span></div>
            <div class="mt-7 h-3 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-amber-500" style="width: {{ $pendingPercent }}%"></div></div>
            <a href="{{ auth()->user()->role === \App\Enums\UserRole::USER ? route('perjalanan-saya') : route('verifikasi.index') }}" class="mt-5 inline-flex text-sm font-semibold text-slate-700 hover:underline">Lihat laporan terkait →</a>
        </article>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="font-bold text-slate-900">Perjalanan terbaru</h2>
                <p class="mt-1 text-xs text-slate-500">Ringkasan laporan yang baru diperbarui.</p>
            </div>
            @if (auth()->user()->role === \App\Enums\UserRole::ADMIN)
                <a href="{{ route('admin.perjalanan-dinas.index') }}" class="text-sm font-semibold text-slate-700 hover:underline">Semua laporan</a>
            @elseif (auth()->user()->role === \App\Enums\UserRole::KEUANGAN)
                <a href="{{ route('verifikasi.index') }}" class="text-sm font-semibold text-slate-700 hover:underline">Buka verifikasi</a>
            @else
                <a href="{{ route('perjalanan-saya') }}" class="text-sm font-semibold text-slate-700 hover:underline">Perjalanan Saya</a>
            @endif
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
                <caption class="sr-only">Lima perjalanan dinas terbaru</caption>
                <thead class="bg-slate-100 text-xs uppercase text-slate-600"><tr><th scope="col" class="px-5 py-3">Nomor surat</th><th scope="col" class="px-5 py-3">Pelaksana</th><th scope="col" class="px-5 py-3">Periode</th><th scope="col" class="px-5 py-3">Status</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($laporanTerbaru as $laporan)
                        <tr>
                            <td class="px-5 py-3 font-semibold">{{ $laporan->no_st }}<p class="mt-1 max-w-xs truncate text-xs font-normal text-slate-500">{{ $laporan->perihal }}</p></td>
                            <td class="px-5 py-3">{{ $laporan->pelaksana->nama }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $laporan->tanggal_mulai->format('d M Y') }}</td>
                            <td class="px-5 py-3"><x-status-badge :status="$laporan->status->value" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-10 text-center text-slate-500">Belum ada data perjalanan dinas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
