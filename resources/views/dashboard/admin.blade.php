<x-app-layout headerTitle="Dashboard Admin">
    <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
        <div class="rounded-3xl bg-gradient-to-br from-slate-900 to-blue-800 p-6 text-white shadow-lg sm:p-8">
            <p class="text-sm font-medium text-blue-100">Ringkasan administrasi</p>
            <h2 class="mt-1 text-2xl font-semibold tracking-tight">Halo, {{ Auth::user()->nama }}</h2>
            <p class="mt-1 text-sm text-blue-100">Pantau anggaran dan perkembangan laporan perjalanan dinas.</p>
        </div>
        <a href="{{ route('admin.perjalanan-dinas.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-white px-5 text-sm font-semibold text-slate-900 transition-colors hover:bg-blue-50">Buat laporan</a>
        </div>
    </div>
    <x-dashboard-summary :pagu="$pagu" :terpakai="$terpakai" :sisa="$sisa" :menunggu-verifikasi="$menungguVerifikasi" :laporan-terbaru="$laporanTerbaru" />
</x-app-layout>
