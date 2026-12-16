<x-app-layout headerTitle="Dashboard Admin">
    <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
        <div>
            <p class="text-sm font-medium text-slate-600">Ringkasan administrasi</p>
            <h2 class="mt-1 text-2xl font-semibold tracking-tight text-slate-950">Halo, {{ Auth::user()->nama }}</h2>
            <p class="mt-1 text-sm text-slate-600">Pantau anggaran dan perkembangan laporan perjalanan dinas.</p>
        </div>
        <a href="{{ route('admin.perjalanan-dinas.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-slate-900 px-5 text-sm font-semibold text-white transition-colors hover:bg-slate-700">Buat laporan</a>
    </div>
    <x-dashboard-summary :pagu="$pagu" :terpakai="$terpakai" :sisa="$sisa" :menunggu-verifikasi="$menungguVerifikasi" :laporan-terbaru="$laporanTerbaru" />
</x-app-layout>
