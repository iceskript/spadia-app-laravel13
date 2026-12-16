<x-app-layout headerTitle="Dashboard Pegawai">
    <div class="mb-6">
        <p class="text-sm font-medium text-slate-700">Ruang kerja pelaksana</p>
        <h2 class="mt-1 text-2xl font-bold text-slate-950">Selamat datang, {{ auth()->user()->nama }}</h2>
        <p class="mt-1 text-sm text-slate-500">Pantau surat tugas dan lengkapi laporan perjalanan Anda.</p>
    </div>
    <x-dashboard-summary :pagu="$pagu" :terpakai="$terpakai" :sisa="$sisa" :menunggu-verifikasi="$menungguVerifikasi" :laporan-terbaru="$laporanTerbaru" />
</x-app-layout>
