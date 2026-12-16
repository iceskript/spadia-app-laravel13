<x-app-layout headerTitle="Detail Laporan">
    <div class="mx-auto max-w-5xl">
        <a href="{{ route('admin.perjalanan-dinas.index') }}" class="text-sm font-semibold text-slate-700 hover:underline">← Kembali ke daftar</a>
        <div class="mt-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-700">{{ $perjalananDina->no_st }}</p>
            <h2 class="mt-1 text-2xl font-bold text-slate-950">{{ $perjalananDina->perihal }}</h2>
            <div class="mt-4 flex flex-wrap gap-3">
                <button type="button" data-open-dialog="admin-detail" class="min-h-11 rounded-xl bg-slate-900 px-5 text-sm font-semibold text-white hover:bg-slate-700">Buka detail laporan</button>
                <a href="{{ route('perjalanan.docx', $perjalananDina->id) }}" class="inline-flex min-h-11 items-center rounded-xl border border-slate-300 px-5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Unduh laporan DOCX</a>
            </div>
        </div>
    </div>

    <dialog id="admin-detail" data-autoshow-dialog aria-labelledby="admin-detail-title" class="travel-dialog w-full max-w-5xl rounded-2xl border-0 p-0 shadow-2xl">
        <div class="flex max-h-[92vh] flex-col overflow-hidden bg-white sm:max-h-[88vh]">
            <header class="flex shrink-0 items-start justify-between gap-4 border-b border-slate-200 px-5 py-4 sm:px-7">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-700">Detail laporan perjalanan</p>
                    <h1 id="admin-detail-title" class="mt-1 text-xl font-bold text-slate-950">{{ $perjalananDina->no_st }}</h1>
                    <p class="mt-1 text-sm text-slate-600">{{ $perjalananDina->pelaksana->nama }} · {{ $perjalananDina->perihal }}</p>
                </div>
                <form method="dialog"><button autofocus class="min-h-11 min-w-11 rounded-xl border border-slate-200 text-xl text-slate-600" aria-label="Tutup detail">×</button></form>
            </header>
            <div class="min-h-0 flex-1 space-y-7 overflow-y-auto p-5 sm:p-7">
                <section aria-labelledby="admin-info">
                    <h2 id="admin-info" class="font-bold text-slate-900">Info &amp; Rencana</h2>
                    <dl class="mt-3 grid gap-3 rounded-xl bg-slate-50 p-4 text-sm sm:grid-cols-3">
                        <div><dt class="text-xs text-slate-500">Status</dt><dd class="mt-1"><x-status-badge :status="$perjalananDina->status->value" /></dd></div>
                        <div><dt class="text-xs text-slate-500">Periode</dt><dd class="mt-1 font-medium">{{ $perjalananDina->tanggal_mulai->format('d M Y') }} – {{ $perjalananDina->tanggal_selesai->format('d M Y') }}</dd></div>
                        <div><dt class="text-xs text-slate-500">Total rencana</dt><dd class="mt-1 font-semibold">{{ \App\Support\Uang::rupiahDariSen($perjalananDina->total_rencana) }}</dd></div>
                    </dl>
                    <div class="mt-3 overflow-x-auto rounded-xl border border-slate-200">
                        <table class="w-full min-w-[700px] text-left text-sm">
                            <caption class="sr-only">Rincian matriks rencana</caption>
                            <thead class="bg-slate-100 text-xs text-slate-600"><tr><th scope="col" class="px-3 py-3">Kegiatan / Tujuan</th><th scope="col" class="px-3 py-3">Kode anggaran</th><th scope="col" class="px-3 py-3 text-right">OH</th><th scope="col" class="px-3 py-3 text-right">UH</th><th scope="col" class="px-3 py-3 text-right">Transport</th><th scope="col" class="px-3 py-3 text-right">Penginapan</th></tr></thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($perjalananDina->barisMatriks as $baris)
                                    <tr>
                                        <td class="px-3 py-3 font-medium">{{ $baris->kegiatan }}<p class="mt-1 text-xs text-slate-500">{{ $baris->tujuan }}</p></td>
                                        <td class="px-3 py-3">{{ $baris->kodeAnggaran->kode_pok }}</td>
                                        <td class="px-3 py-3 text-right">{{ $baris->jumlah_oh }}</td>
                                        <td class="px-3 py-3 text-right">{{ \App\Support\Uang::rupiah($baris->uh_rencana) }}</td>
                                        <td class="px-3 py-3 text-right">{{ \App\Support\Uang::rupiah($baris->transport_rencana) }}</td>
                                        <td class="px-3 py-3 text-right">{{ \App\Support\Uang::rupiah($baris->penginapan_rencana) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="px-3 py-6 text-center text-slate-500">Belum ada rincian rencana.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <section aria-labelledby="admin-realisasi">
                    <h2 id="admin-realisasi" class="font-bold text-slate-900">Realisasi &amp; Bukti</h2>
                    <div class="mt-3 overflow-x-auto rounded-xl border border-slate-200">
                        <table class="w-full min-w-[700px] text-left text-sm">
                            <caption class="sr-only">Rincian realisasi</caption>
                            <thead class="bg-slate-100 text-xs text-slate-600"><tr><th scope="col" class="px-3 py-3">Kegiatan</th><th scope="col" class="px-3 py-3 text-right">Uang harian</th><th scope="col" class="px-3 py-3 text-right">Transport</th><th scope="col" class="px-3 py-3 text-right">Penginapan</th><th scope="col" class="px-3 py-3">Catatan</th></tr></thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($perjalananDina->barisMatriks as $baris)
                                    <tr><td class="px-3 py-3 font-medium">{{ $baris->kegiatan }}</td><td class="px-3 py-3 text-right">{{ \App\Support\Uang::rupiah($baris->uh_realisasi) }}</td><td class="px-3 py-3 text-right">{{ \App\Support\Uang::rupiah($baris->transport_realisasi) }}</td><td class="px-3 py-3 text-right">{{ \App\Support\Uang::rupiah($baris->penginapan_realisasi) }}</td><td class="px-3 py-3">{{ $baris->catatan_realisasi ?: '—' }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <ul class="mt-3 space-y-3">
                        @forelse ($perjalananDina->dokumen as $dokumen)
                            <li class="rounded-xl border border-slate-200 p-4">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <strong>{{ $dokumen->jenis->value }}</strong>
                                    <a href="{{ route('dokumen.download', $dokumen) }}" class="font-semibold text-slate-700 hover:underline">Unduh bukti</a>
                                </div>
                            </li>
                        @empty
                            <li class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Belum ada bukti perjalanan.</li>
                        @endforelse
                    </ul>
                </section>

                @if ($perjalananDina->status === \App\Enums\StatusPerjalanan::DRAFT)
                    <section aria-labelledby="admin-catatan-revisi" class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                        <h2 id="admin-catatan-revisi" class="font-bold text-amber-950">Catatan revisi</h2>
                        @php $catatanRevisi = $perjalananDina->verifikasi->where('status', \App\Enums\StatusVerifikasi::REVISI); @endphp
                        @forelse ($catatanRevisi as $revision)
                            <p class="mt-2 whitespace-pre-line text-sm text-slate-800">{{ $revision->catatan }}</p>
                        @empty
                            <p class="mt-2 text-sm text-slate-700">Belum ada catatan revisi untuk draft ini.</p>
                        @endforelse
                    </section>
                @endif
            </div>
            <footer class="shrink-0 flex justify-end gap-2 border-t border-slate-200 px-5 py-3 sm:px-7">
                @if ($perjalananDina->status === \App\Enums\StatusPerjalanan::DRAFT)
                    <a href="{{ route('admin.perjalanan-dinas.edit', $perjalananDina) }}" class="inline-flex min-h-10 items-center rounded-lg border border-slate-300 px-4 text-sm font-semibold">Ubah draft</a>
                @endif
                <a href="{{ route('admin.perjalanan-dinas.index') }}" class="inline-flex min-h-10 items-center rounded-lg bg-slate-900 px-4 text-sm font-semibold text-white">Tutup detail</a>
            </footer>
        </div>
    </dialog>
</x-app-layout>
