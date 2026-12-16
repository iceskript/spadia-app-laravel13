<x-app-layout :headerTitle="$perjalananDinas->exists ? 'Ubah Draft Perjalanan' : 'Buat Laporan Perjalanan'">
    @include('admin.perjalanan-dinas._form', ['asModal' => false])
</x-app-layout>
