<x-app-layout headerTitle="Dashboard Keuangan">
    <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
        <div class="rounded-3xl bg-gradient-to-br from-emerald-700 to-slate-900 p-6 text-white shadow-lg sm:p-8">
            <p class="text-sm font-medium text-emerald-100">Ruang kerja keuangan</p>
            <h2 class="mt-1 text-2xl font-bold">Ringkasan verifikasi</h2>
            <p class="mt-1 text-sm text-emerald-100">Periksa kelengkapan dokumen, nilai realisasi, dan catatan pelaksana.</p>
        </div>
        <a href="{{ route('verifikasi.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-white px-5 text-sm font-semibold text-slate-900">Buka daftar pending</a>
        </div>
    </div>
    <x-dashboard-summary :pagu="$pagu" :terpakai="$terpakai" :sisa="$sisa" :menunggu-verifikasi="$menungguVerifikasi" :laporan-terbaru="$laporanTerbaru" />
</x-app-layout>
