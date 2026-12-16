<x-app-layout headerTitle="Perjalanan Saya">
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-medium text-slate-700">Perjalanan dinas</p>
                <h2 class="mt-1 text-2xl font-bold text-slate-950">Perjalanan Saya</h2>
                <p class="mt-1 text-sm text-slate-500">Pantau surat tugas, lengkapi realisasi, dan kirim bukti perjalanan.</p>
            </div>
            <form method="GET" class="flex gap-2">
                <label for="status" class="sr-only">Filter status</label>
                <select id="status" name="status" class="min-h-11 rounded-xl border-slate-300 text-sm">
                    <option value="">Semua status</option>
                    @foreach (\App\Enums\StatusPerjalanan::cases() as $status)
                        <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->value }}</option>
                    @endforeach
                </select>
                <button class="min-h-11 rounded-xl bg-slate-900 px-4 text-sm font-semibold text-white">Filter</button>
            </form>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-left text-sm">
                    <caption class="sr-only">Daftar perjalanan dinas milik saya</caption>
                    <thead class="bg-slate-100 text-xs uppercase tracking-wide text-slate-600">
                        <tr>
                            <th scope="col" class="px-4 py-3">Nomor surat / Perihal</th>
                            <th scope="col" class="px-4 py-3">Jadwal</th>
                            <th scope="col" class="px-4 py-3 text-right">Realisasi</th>
                            <th scope="col" class="px-4 py-3">Status perjalanan</th>
                            <th scope="col" class="px-4 py-3">Verifikasi</th>
                            <th scope="col" class="px-4 py-3 text-right">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($perjalananDinas as $laporan)
                            <tr>
                                <td class="px-4 py-4">
                                    <p class="font-semibold text-slate-900">{{ $laporan->no_st }}</p>
                                    <p class="mt-1 max-w-xs truncate text-xs text-slate-500">{{ $laporan->perihal }}</p>
                                </td>
                                <td class="px-4 py-4 text-slate-600">{{ $laporan->tanggal_mulai->format('d M Y') }} – {{ $laporan->tanggal_selesai->format('d M Y') }}</td>
                                <td class="px-4 py-4 text-right font-medium">{{ \App\Support\Uang::rupiahDariSen($laporan->total_realisasi) }}</td>
                                <td class="px-4 py-4"><x-status-badge :status="$laporan->status->value" /></td>
                                <td class="px-4 py-4 text-slate-600">{{ $laporan->verifikasiTerbaru?->status?->value ?? 'Belum diajukan' }}</td>
                                <td class="px-4 py-4 text-right">
                                    <a href="{{ route('perjalanan-detail', $laporan) }}" class="inline-flex min-h-10 items-center rounded-lg border border-slate-300 px-3 font-semibold text-slate-700 hover:bg-slate-100">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-14 text-center"><p class="font-semibold text-slate-800">Belum ada perjalanan</p><p class="mt-1 text-sm text-slate-500">Surat tugas akan muncul di sini setelah diterbitkan.</p></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 px-4 py-3">{{ $perjalananDinas->links() }}</div>
        </div>
    </div>
</x-app-layout>
