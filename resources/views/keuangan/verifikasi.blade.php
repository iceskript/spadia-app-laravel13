<x-app-layout headerTitle="Verifikasi Laporan">
    <div class="space-y-6">
        <div>
            <p class="text-sm font-medium text-slate-700">Pemeriksaan keuangan</p>
            <h2 class="mt-1 text-2xl font-bold text-slate-950">Menunggu verifikasi</h2>
            <p class="mt-1 text-sm text-slate-500">Tinjau rincian dan bukti sebelum menyetujui atau meminta revisi.</p>
        </div>
        <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <caption class="sr-only">Laporan yang menunggu verifikasi keuangan</caption>
                    <thead class="bg-slate-100 text-xs uppercase text-slate-600">
                        <tr><th scope="col" class="px-4 py-3">Nomor surat</th><th scope="col" class="px-4 py-3">Pelaksana</th><th scope="col" class="px-4 py-3">Tanggal</th><th scope="col" class="px-4 py-3 text-right">Rencana</th><th scope="col" class="px-4 py-3 text-right">Realisasi</th><th scope="col" class="px-4 py-3 text-right">Aksi</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($verifikasi as $item)
                            @php $laporan = $item->perjalananDinas; @endphp
                            <tr>
                                <td class="px-4 py-4"><p class="font-semibold">{{ $laporan->no_st }}</p><p class="mt-1 max-w-xs truncate text-xs text-slate-500">{{ $laporan->perihal }}</p></td>
                                <td class="px-4 py-4">{{ $laporan->pelaksana->nama }}</td>
                                <td class="px-4 py-4 whitespace-nowrap">{{ $laporan->tanggal_mulai->format('d M Y') }}</td>
                                <td class="px-4 py-4 text-right">{{ \App\Support\Uang::rupiahDariSen($laporan->total_rencana) }}</td>
                                <td class="px-4 py-4 text-right">{{ \App\Support\Uang::rupiahDariSen($laporan->total_realisasi) }}</td>
                                <td class="px-4 py-4 text-right">
                                    <button type="button" data-open-dialog="review-{{ $item->id }}" class="min-h-10 rounded-lg bg-slate-900 px-4 text-sm font-semibold text-white hover:bg-slate-700">
                                        Tinjau laporan
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-14 text-center"><p class="font-semibold text-slate-800">Tidak ada laporan tertunda</p><p class="mt-1 text-sm text-slate-500">Pengajuan baru akan muncul di halaman ini.</p></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 px-4 py-3">{{ $verifikasi->links() }}</div>
        </section>

        @foreach ($verifikasi as $item)
            @php $laporan = $item->perjalananDinas; @endphp
            <dialog id="review-{{ $item->id }}" aria-labelledby="review-title-{{ $item->id }}" class="travel-dialog w-full max-w-5xl rounded-2xl border-0 p-0 shadow-2xl">
                <div class="flex max-h-[92vh] flex-col overflow-hidden bg-white sm:max-h-[88vh]">
                    <header class="flex shrink-0 items-start justify-between gap-4 border-b border-slate-200 px-5 py-4 sm:px-7">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-700">Review verifikasi</p>
                            <h1 id="review-title-{{ $item->id }}" class="mt-1 text-xl font-bold text-slate-950">{{ $laporan->no_st }}</h1>
                            <p class="mt-1 text-sm text-slate-600">{{ $laporan->pelaksana->nama }} · {{ $laporan->perihal }}</p>
                        </div>
                        <form method="dialog"><button class="min-h-11 min-w-11 rounded-xl border border-slate-200 text-xl text-slate-600" aria-label="Tutup tinjauan">×</button></form>
                    </header>
                    <div class="min-h-0 flex-1 space-y-7 overflow-y-auto p-5 sm:p-7">
                        <section>
                            <h2 class="font-bold text-slate-900">Rencana dan realisasi</h2>
                            <div class="mt-3 overflow-x-auto rounded-xl border border-slate-200">
                                <table class="w-full min-w-[850px] text-left text-sm">
                                    <caption class="sr-only">Perbandingan rencana dan realisasi laporan</caption>
                                    <thead class="bg-slate-100 text-xs text-slate-600"><tr><th scope="col" class="px-3 py-3">Kegiatan</th><th scope="col" class="px-3 py-3 text-right">UH rencana</th><th scope="col" class="px-3 py-3 text-right">UH realisasi</th><th scope="col" class="px-3 py-3 text-right">Transport rencana / realisasi</th><th scope="col" class="px-3 py-3 text-right">Penginapan rencana / realisasi</th><th scope="col" class="px-3 py-3">Catatan</th></tr></thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach ($laporan->barisMatriks as $baris)
                                            <tr>
                                                <td class="px-3 py-3"><strong>{{ $baris->kegiatan }}</strong><p class="mt-1 text-xs text-slate-500">{{ $baris->tujuan }}</p></td>
                                                <td class="px-3 py-3 text-right">{{ \App\Support\Uang::rupiah($baris->uh_rencana) }}</td>
                                                <td class="px-3 py-3 text-right">{{ \App\Support\Uang::rupiah($baris->uh_realisasi) }}</td>
                                                <td class="px-3 py-3 text-right">{{ \App\Support\Uang::rupiah($baris->transport_rencana) }}<br><span class="text-slate-500">{{ \App\Support\Uang::rupiah($baris->transport_realisasi) }}</span></td>
                                                <td class="px-3 py-3 text-right">{{ \App\Support\Uang::rupiah($baris->penginapan_rencana) }}<br><span class="text-slate-500">{{ \App\Support\Uang::rupiah($baris->penginapan_realisasi) }}</span></td>
                                                <td class="px-3 py-3 text-slate-600">{{ $baris->catatan_realisasi ?: '—' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-2">
                                <div class="rounded-xl bg-slate-50 p-3"><dt class="text-xs text-slate-500">Total rencana</dt><dd class="mt-1 font-bold">{{ \App\Support\Uang::rupiahDariSen($laporan->total_rencana) }}</dd></div>
                                <div class="rounded-xl bg-slate-50 p-3"><dt class="text-xs text-slate-500">Total realisasi</dt><dd class="mt-1 font-bold">{{ \App\Support\Uang::rupiahDariSen($laporan->total_realisasi) }}</dd></div>
                            </dl>
                        </section>

                        <section>
                            <h2 class="font-bold text-slate-900">Bukti perjalanan</h2>
                            <ul class="mt-3 space-y-3">
                                @forelse ($laporan->dokumen as $dokumen)
                                    <li class="rounded-xl border border-slate-200 p-4">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <p class="font-semibold text-slate-900">{{ $dokumen->jenis->value }}</p>
                                            <a href="{{ route('dokumen.download', $dokumen) }}" class="font-semibold text-slate-700 hover:underline">Unduh bukti</a>
                                        </div>
                                    </li>
                                @empty
                                    <li class="rounded-xl bg-amber-50 p-4 text-sm text-amber-900">Tidak ada dokumen bukti pada laporan ini.</li>
                                @endforelse
                            </ul>
                        </section>

                        @if (auth()->user()->role->value === 'KEUANGAN')
                        <section class="grid gap-4 border-t border-slate-200 pt-5 md:grid-cols-2">
                            <form method="POST" action="{{ route('verifikasi.aksi', [$laporan, 'setujui']) }}" class="space-y-3" data-confirm="Setujui laporan ini? Pastikan seluruh dokumen dan realisasi sudah benar.">
                                @csrf
                                <h2 class="font-bold text-slate-900">Setujui laporan</h2>
                                <label for="catatan-setujui-{{ $item->id }}" class="block text-sm font-medium text-slate-700">Catatan verifikator <span class="text-red-600">*</span></label>
                                <textarea id="catatan-setujui-{{ $item->id }}" name="catatan" required minlength="3" rows="3" class="w-full rounded-xl border-slate-300 text-sm" aria-describedby="catatan-hint-{{ $item->id }}"></textarea>
                                <p id="catatan-hint-{{ $item->id }}" class="text-xs text-slate-500">Catatan wajib diisi untuk menyimpan keputusan.</p>
                                <button class="min-h-11 rounded-xl bg-emerald-700 px-5 text-sm font-semibold text-white hover:bg-emerald-800">Setujui</button>
                            </form>
                            <form method="POST" action="{{ route('verifikasi.aksi', [$laporan, 'revisi']) }}" class="space-y-3" data-confirm="Kirim permintaan revisi untuk laporan ini?">
                                @csrf
                                <h2 class="font-bold text-slate-900">Minta revisi</h2>
                                <label for="catatan-revisi-{{ $item->id }}" class="block text-sm font-medium text-slate-700">Catatan revisi <span class="text-red-600">*</span></label>
                                <textarea id="catatan-revisi-{{ $item->id }}" name="catatan" required minlength="3" rows="3" class="w-full rounded-xl border-slate-300 text-sm"></textarea>
                                <p class="text-xs text-slate-500">Jelaskan bagian yang harus diperbaiki pelaksana.</p>
                                <button class="min-h-11 rounded-xl bg-amber-600 px-5 text-sm font-semibold text-white hover:bg-amber-700">Minta revisi</button>
                            </form>
                        </section>
                        @else
                            <p class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm font-medium text-amber-900">
                                Menunggu verifikasi dari bagian Keuangan
                            </p>
                        @endif
                    </div>
                </div>
            </dialog>
        @endforeach
    </div>
</x-app-layout>
