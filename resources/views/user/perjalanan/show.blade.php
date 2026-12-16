<x-app-layout headerTitle="Detail Perjalanan">
    <div class="mx-auto max-w-5xl">
        <a href="{{ route('perjalanan-saya') }}" class="text-sm font-semibold text-slate-700 hover:underline">← Kembali ke Perjalanan Saya</a>
        <div class="mt-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
                <div>
                    <p class="text-sm font-medium text-slate-700">{{ $perjalananDina->no_st }}</p>
                    <h2 class="mt-1 text-2xl font-bold text-slate-950">{{ $perjalananDina->perihal }}</h2>
                </div>
                <x-status-badge :status="$perjalananDina->status->value" />
            </div>
            <p class="mt-3 text-sm text-slate-500">
                {{ $perjalananDina->tanggal_mulai->format('d M Y') }} – {{ $perjalananDina->tanggal_selesai->format('d M Y') }}
            </p>
            <button type="button" data-open-dialog="detail-perjalanan"
                    class="mt-5 min-h-11 rounded-xl bg-slate-900 px-5 text-sm font-semibold text-white hover:bg-slate-700">
                Buka detail laporan
            </button>
            <a href="{{ route('perjalanan.docx', $perjalananDina->id) }}"
               class="mt-3 inline-flex min-h-11 items-center rounded-xl border border-slate-300 px-5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Unduh Template DOCX
            </a>
        </div>
    </div>

    <dialog id="detail-perjalanan" data-autoshow-dialog aria-labelledby="detail-title"
            class="travel-dialog w-full max-w-4xl rounded-2xl border-0 p-0 shadow-2xl">
        <div class="flex max-h-[92vh] flex-col overflow-hidden bg-white sm:max-h-[88vh]">
            <header class="flex shrink-0 items-start justify-between gap-4 border-b border-slate-200 px-5 py-4 sm:px-7">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-700">Laporan perjalanan</p>
                    <h1 id="detail-title" class="mt-1 text-xl font-bold text-slate-950">{{ $perjalananDina->no_st }}</h1>
                    <p class="mt-1 text-sm text-slate-600">{{ $perjalananDina->perihal }}</p>
                </div>
                <form method="dialog">
                    <button autofocus class="min-h-11 min-w-11 rounded-xl border border-slate-200 text-xl text-slate-600 hover:bg-slate-50" aria-label="Tutup detail">×</button>
                </form>
            </header>

            <div class="min-h-0 flex-1 overflow-y-auto p-5 sm:p-7">
                <section aria-labelledby="info-heading">
                    <h2 id="info-heading" class="text-base font-bold text-slate-900">Info &amp; Rencana</h2>
                    <dl class="mt-4 grid gap-4 rounded-xl bg-slate-50 p-4 text-sm sm:grid-cols-2">
                        <div><dt class="text-xs text-slate-500">Tanggal</dt><dd class="mt-1 font-medium text-slate-800">{{ $perjalananDina->tanggal_mulai->format('d M Y') }} – {{ $perjalananDina->tanggal_selesai->format('d M Y') }}</dd></div>
                        <div><dt class="text-xs text-slate-500">Total rencana</dt><dd class="mt-1 font-semibold text-slate-900">{{ \App\Support\Uang::rupiahDariSen($perjalananDina->total_rencana) }}</dd></div>
                    </dl>
                    <div class="mt-4 overflow-x-auto rounded-xl border border-slate-200">
                        <table class="w-full min-w-[700px] text-left text-sm">
                            <caption class="sr-only">Rincian rencana perjalanan</caption>
                            <thead class="bg-slate-100 text-xs text-slate-600">
                                <tr>
                                    <th scope="col" class="px-3 py-3">Kegiatan / Tujuan</th>
                                    <th scope="col" class="px-3 py-3">Anggaran</th>
                                    <th scope="col" class="px-3 py-3 text-right">OH</th>
                                    <th scope="col" class="px-3 py-3 text-right">Uang harian</th>
                                    <th scope="col" class="px-3 py-3 text-right">Transport</th>
                                    <th scope="col" class="px-3 py-3 text-right">Penginapan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($perjalananDina->barisMatriks as $baris)
                                    <tr>
                                        <td class="px-3 py-3"><p class="font-medium text-slate-900">{{ $baris->kegiatan }}</p><p class="mt-1 text-xs text-slate-500">{{ $baris->tujuan }}</p></td>
                                        <td class="px-3 py-3 text-slate-700">{{ $baris->kodeAnggaran->kode_pok }}</td>
                                        <td class="px-3 py-3 text-right">{{ $baris->jumlah_oh }}</td>
                                        <td class="px-3 py-3 text-right">{{ \App\Support\Uang::rupiah($baris->uh_rencana) }}</td>
                                        <td class="px-3 py-3 text-right">{{ \App\Support\Uang::rupiah($baris->transport_rencana) }}</td>
                                        <td class="px-3 py-3 text-right">{{ \App\Support\Uang::rupiah($baris->penginapan_rencana) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

                <section aria-labelledby="realisasi-heading" class="mt-8">
                    <h2 id="realisasi-heading" class="text-base font-bold text-slate-900">Realisasi &amp; Bukti</h2>
                    @if ($perjalananDina->status === \App\Enums\StatusPerjalanan::BERJALAN && $perjalananDina->verifikasiTerbaru?->status !== \App\Enums\StatusVerifikasi::PENDING)
                        <form method="POST" action="{{ route('perjalanan-dinas.update-realisasi', $perjalananDina) }}" enctype="multipart/form-data" class="mt-4 space-y-5">
                            @csrf
                            <div class="overflow-x-auto rounded-xl border border-slate-200">
                                <table class="w-full min-w-[700px] text-left text-sm">
                                    <caption class="sr-only">Isian realisasi setiap baris rencana</caption>
                                    <thead class="bg-slate-100 text-xs text-slate-600">
                                        <tr>
                                            <th scope="col" class="px-3 py-3">Kegiatan</th>
                                            <th scope="col" class="px-3 py-3">UH realisasi</th>
                                            <th scope="col" class="px-3 py-3">Transport</th>
                                            <th scope="col" class="px-3 py-3">Penginapan</th>
                                            <th scope="col" class="px-3 py-3">Catatan</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach ($perjalananDina->barisMatriks as $baris)
                                            <tr>
                                                <td class="px-3 py-3 font-medium">{{ $baris->kegiatan }}</td>
                                                <td class="px-3 py-3"><label class="sr-only" for="uh-{{ $baris->id }}">Uang harian realisasi</label><input id="uh-{{ $baris->id }}" type="number" step="0.01" min="0" name="rows[{{ $baris->id }}][uh_realisasi]" value="{{ old("rows.{$baris->id}.uh_realisasi", $baris->uh_realisasi) }}" class="min-h-10 w-32 rounded-lg border-slate-300 text-sm"></td>
                                                <td class="px-3 py-3"><label class="sr-only" for="transport-{{ $baris->id }}">Transport realisasi</label><input id="transport-{{ $baris->id }}" type="number" step="0.01" min="0" name="rows[{{ $baris->id }}][transport_realisasi]" value="{{ old("rows.{$baris->id}.transport_realisasi", $baris->transport_realisasi) }}" class="min-h-10 w-32 rounded-lg border-slate-300 text-sm"></td>
                                                <td class="px-3 py-3"><label class="sr-only" for="hotel-{{ $baris->id }}">Penginapan realisasi</label><input id="hotel-{{ $baris->id }}" type="number" step="0.01" min="0" name="rows[{{ $baris->id }}][penginapan_realisasi]" value="{{ old("rows.{$baris->id}.penginapan_realisasi", $baris->penginapan_realisasi) }}" class="min-h-10 w-32 rounded-lg border-slate-300 text-sm"></td>
                                                <td class="px-3 py-3"><label class="sr-only" for="catatan-{{ $baris->id }}">Catatan realisasi</label><input id="catatan-{{ $baris->id }}" name="rows[{{ $baris->id }}][catatan_realisasi]" value="{{ old("rows.{$baris->id}.catatan_realisasi", $baris->catatan_realisasi) }}" class="min-h-10 w-40 rounded-lg border-slate-300 text-sm"></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div x-data="{ uploads: [], addUpload() { this.uploads.push({ key: Date.now() + Math.random() }); } }" class="rounded-xl border border-slate-200 p-4">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        <h3 class="font-semibold text-slate-900">Unggah bukti</h3>
                                        <p class="mt-1 text-xs text-slate-500">JPG, JPEG, PNG, PDF; DOCX untuk SPPD. Maksimal 5 MB per berkas.</p>
                                    </div>
                                    <button type="button" @click="addUpload()" class="min-h-10 rounded-lg border border-slate-300 px-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">+ Tambah berkas</button>
                                </div>
                                <template x-for="(upload, index) in uploads" :key="upload.key">
                                    <div class="mt-3 grid gap-3 rounded-lg bg-slate-50 p-3 sm:grid-cols-[12rem_1fr_auto]">
                                        <label class="sr-only" :for="`jenis-${index}`">Jenis bukti</label>
                                        <select :id="`jenis-${index}`" :name="`dokumen[${index}][jenis]`" class="min-h-11 rounded-lg border-slate-300 text-sm">
                                            <option value="">Pilih jenis</option>
                                            <option value="BILL_HOTEL">Bill hotel</option>
                                            <option value="TIKET">Tiket</option>
                                            <option value="SPPD_BERTTD">SPPD bertanda tangan</option>
                                            <option value="FOTO">Foto</option>
                                        </select>
                                        <label class="sr-only" :for="`file-${index}`">Pilih file bukti</label>
                                        <input :id="`file-${index}`" :name="`dokumen[${index}][file]`" type="file" accept=".jpg,.jpeg,.png,.pdf,.docx" class="min-h-11 w-full rounded-lg border border-slate-300 bg-white text-sm">
                                        <button type="button" @click="uploads.splice(index, 1)" class="min-h-11 rounded-lg px-3 text-sm font-semibold text-red-700 hover:bg-red-50">Hapus</button>
                                    </div>
                                </template>
                                <ul class="mt-4 space-y-2">
                                    @foreach ($perjalananDina->dokumen as $dokumen)
                                        <li class="flex flex-wrap items-center justify-between gap-2 rounded-lg bg-slate-50 px-3 py-2 text-sm">
                                        <span><strong>{{ $dokumen->jenis->value }}</strong></span>
                                            <a href="{{ route('dokumen.download', $dokumen) }}" class="font-semibold text-slate-700 hover:underline">Unduh bukti</a>
                                        </li>
                                    @endforeach
                                </ul>
                                <button type="submit" class="mt-4 min-h-11 rounded-xl bg-slate-900 px-5 text-sm font-semibold text-white hover:bg-slate-700">Simpan realisasi dan bukti</button>
                            </div>
                        </form>

                        <form method="POST" action="{{ route('perjalanan-dinas.submit-verifikasi', $perjalananDina) }}" class="mt-4 border-t border-slate-200 pt-4">
                            @csrf
                            <p class="mb-3 text-sm text-slate-600">Pastikan sudah ada minimal satu bukti sebelum mengajukan verifikasi.</p>
                            <button type="submit" class="min-h-11 rounded-xl bg-emerald-700 px-5 text-sm font-semibold text-white hover:bg-emerald-800">
                                Ajukan Verifikasi
                            </button>
                        </form>
                    @else
                        <div class="mt-4 rounded-xl bg-slate-50 p-4 text-sm text-slate-700">
                            @if ($perjalananDina->verifikasiTerbaru?->status === \App\Enums\StatusVerifikasi::PENDING)
                                <p class="mb-3 rounded-lg bg-slate-50 p-3 font-medium text-slate-900">Laporan sedang menunggu verifikasi keuangan; realisasi tidak dapat diubah sementara.</p>
                            @endif
                            <p>Realisasi tercatat: <strong>{{ \App\Support\Uang::rupiahDariSen($perjalananDina->total_realisasi) }}</strong></p>
                            <ul class="mt-3 space-y-2">
                                @forelse ($perjalananDina->dokumen as $dokumen)
                                    <li class="flex flex-wrap items-center justify-between gap-2 rounded-lg bg-white px-3 py-2">
                                        <span>{{ $dokumen->jenis->value }}</span>
                                        <a href="{{ route('dokumen.download', $dokumen) }}" class="font-semibold text-slate-700 hover:underline">Unduh bukti</a>
                                    </li>
                                @empty
                                    <li>Belum ada bukti yang diunggah.</li>
                                @endforelse
                            </ul>
                        </div>
                    @endif
                </section>

                <section aria-labelledby="catatan-heading" class="mt-8">
                    <h2 id="catatan-heading" class="text-base font-bold text-slate-900">Catatan revisi</h2>
                    @php $revisions = $perjalananDina->verifikasi->where('status', \App\Enums\StatusVerifikasi::REVISI); @endphp
                    @forelse ($revisions as $revision)
                        <article class="mt-3 rounded-xl border border-amber-200 bg-amber-50 p-4">
                            <p class="text-xs font-semibold uppercase text-amber-800">Revisi · {{ $revision->verified_at?->format('d M Y H:i') }}</p>
                            <p class="mt-2 whitespace-pre-line text-sm text-slate-800">{{ $revision->catatan }}</p>
                        </article>
                    @empty
                        <p class="mt-3 text-sm text-slate-500">Belum ada catatan revisi.</p>
                    @endforelse
                </section>
            </div>

            <footer class="shrink-0 border-t border-slate-200 px-5 py-3 text-right sm:px-7">
                <a href="{{ route('perjalanan-saya') }}" class="inline-flex min-h-10 items-center rounded-lg border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50">Tutup detail</a>
            </footer>
        </div>
    </dialog>
</x-app-layout>
