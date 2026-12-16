<x-app-layout headerTitle="Dashboard Pegawai">
    <div class="mb-6 overflow-hidden rounded-3xl bg-gradient-to-br from-blue-700 via-indigo-700 to-slate-900 p-6 text-white shadow-lg sm:p-8">
        <p class="text-sm font-medium text-blue-100">Ruang kerja pelaksana</p>
        <h2 class="mt-1 text-2xl font-bold">Selamat datang, {{ auth()->user()->nama }}</h2>
        <p class="mt-1 max-w-xl text-sm text-blue-100">Pantau surat tugas dan lengkapi laporan perjalanan Anda.</p>
    </div>
    <x-dashboard-summary :pagu="$pagu" :terpakai="$terpakai" :sisa="$sisa" :menunggu-verifikasi="$menungguVerifikasi" :laporan-terbaru="$laporanTerbaru" />
</x-app-layout>
