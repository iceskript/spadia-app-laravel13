<x-app-layout headerTitle="Dashboard Keuangan">
    <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
        <div>
            <p class="text-sm font-medium text-slate-700">Ruang kerja keuangan</p>
            <h2 class="mt-1 text-2xl font-bold text-slate-950">Ringkasan verifikasi</h2>
            <p class="mt-1 text-sm text-slate-500">Periksa kelengkapan dokumen, nilai realisasi, dan catatan pelaksana.</p>
        </div>
        <a href="{{ route('verifikasi.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-slate-900 px-5 text-sm font-semibold text-white">Buka daftar pending</a>
    </div>
    <x-dashboard-summary :pagu="$pagu" :terpakai="$terpakai" :sisa="$sisa" :menunggu-verifikasi="$menungguVerifikasi" :laporan-terbaru="$laporanTerbaru" />
</x-app-layout>
