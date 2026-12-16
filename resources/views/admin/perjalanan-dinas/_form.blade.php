@php
    $isEditing = $perjalananDinas->exists;
    $matrixRows = old('rows', $isEditing
        ? $perjalananDinas->barisMatriks->map(fn ($row) => [
            'kode_anggaran_id' => $row->kode_anggaran_id,
            'standar_biaya_id' => $row->standar_biaya_id,
            'kegiatan' => $row->kegiatan,
            'tujuan' => $row->tujuan,
            'jumlah_oh' => $row->jumlah_oh,
            'representatif_rencana' => $row->representatif_rencana,
            'transport_rencana' => $row->transport_rencana,
            'penginapan_rencana' => $row->penginapan_rencana,
            'uh_rencana' => $row->uh_rencana,
            'rate' => $row->standarBiaya?->uang_harian ?? 0,
        ])->all()
        : [[
            'kode_anggaran_id' => '',
            'standar_biaya_id' => '',
            'kegiatan' => '',
            'tujuan' => '',
            'jumlah_oh' => 1,
            'representatif_rencana' => 0,
            'transport_rencana' => 0,
            'penginapan_rencana' => 0,
            'uh_rencana' => 0,
            'rate' => 0,
        ]]);
    $rates = $standarBiayas->mapWithKeys(fn ($item) => [$item->id => (string) $item->uang_harian]);
@endphp

    <div class="{{ ($asModal ?? false) ? 'space-y-5' : 'mx-auto max-w-6xl space-y-6' }}">
        @unless ($asModal ?? false)
        <div>
            <a href="{{ route('admin.perjalanan-dinas.index') }}" class="text-sm font-semibold text-slate-700 hover:underline">← Kembali ke daftar</a>
            <h2 id="report-form-title" class="mt-3 text-2xl font-bold text-slate-950">{{ $isEditing ? 'Ubah draft' : 'Buat laporan perjalanan dinas' }}</h2>
            <p class="mt-1 text-sm text-slate-500">Uang harian dihitung otomatis dari standar biaya × jumlah orang-hari.</p>
        </div>
        @endunless

        <form method="POST"
              action="{{ $isEditing ? route('admin.perjalanan-dinas.update', $perjalananDinas) : route('admin.perjalanan-dinas.store') }}"
              enctype="multipart/form-data" aria-labelledby="{{ ($asModal ?? false) ? 'create-report-title' : 'report-form-title' }}" class="space-y-5">
            @csrf
            @if ($isEditing) @method('PUT') @endif

            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert" aria-labelledby="report-errors-title">
                    <h3 id="report-errors-title" class="font-semibold">Laporan belum dapat disimpan</h3>
                    <p class="mt-1">Periksa kembali isian yang ditandai berikut.</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <h3 class="text-base font-bold text-slate-900">Informasi surat tugas</h3>
                <div class="mt-5 grid gap-5 md:grid-cols-2">
                    <div>
                        <label for="no_st" class="mb-1.5 block text-sm font-medium text-slate-700">Nomor surat tugas <span class="text-red-600">*</span></label>
                        <x-text-input id="no_st" name="no_st" :value="old('no_st', $perjalananDinas->no_st)" :invalid="$errors->has('no_st')" required autofocus
                                      class="min-h-11 w-full rounded-xl border-slate-300 text-sm" autocomplete="off" />
                        @error('no_st') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="pelaksana_id" class="mb-1.5 block text-sm font-medium text-slate-700">Pelaksana <span class="text-red-600">*</span></label>
                        <select id="pelaksana_id" name="pelaksana_id" required class="min-h-11 w-full rounded-xl border-slate-300 text-sm">
                            <option value="">Pilih pegawai</option>
                            @foreach ($pelaksana as $pegawai)
                                <option value="{{ $pegawai->id }}" @selected(old('pelaksana_id', $perjalananDinas->pelaksana_id) == $pegawai->id)>
                                    {{ $pegawai->nama }}{{ $pegawai->nip ? ' · '.$pegawai->nip : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('pelaksana_id') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="perihal" class="mb-1.5 block text-sm font-medium text-slate-700">Perihal <span class="text-red-600">*</span></label>
                        <textarea id="perihal" name="perihal" rows="2" required class="w-full rounded-xl border-slate-300 text-sm">{{ old('perihal', $perjalananDinas->perihal) }}</textarea>
                        @error('perihal') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="tanggal_mulai" class="mb-1.5 block text-sm font-medium text-slate-700">Tanggal mulai <span class="text-red-600">*</span></label>
                        <input id="tanggal_mulai" type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', $perjalananDinas->tanggal_mulai?->format('Y-m-d')) }}" required class="min-h-11 w-full rounded-xl border-slate-300 text-sm">
                        @error('tanggal_mulai') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="tanggal_selesai" class="mb-1.5 block text-sm font-medium text-slate-700">Tanggal selesai <span class="text-red-600">*</span></label>
                        <input id="tanggal_selesai" type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', $perjalananDinas->tanggal_selesai?->format('Y-m-d')) }}" required class="min-h-11 w-full rounded-xl border-slate-300 text-sm">
                        @error('tanggal_selesai') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            <section x-data="{
                    rows: @js($matrixRows),
                    rates: @js($rates),
                    addRow() {
                        this.rows.push({ kode_anggaran_id: '', standar_biaya_id: '', kegiatan: '', tujuan: '', jumlah_oh: 1, representatif_rencana: 0, transport_rencana: 0, penginapan_rencana: 0, rate: 0 });
                    },
                    updateRate(row) {
                        row.rate = Number(this.rates[row.standar_biaya_id] || 0);
                    },
                    uangHarian(row) {
                        return Number(row.rate || this.rates[row.standar_biaya_id] || 0) * Number(row.jumlah_oh || 0);
                    }
                }"
                class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Rencana dan alokasi anggaran</h3>
                        <p class="mt-1 text-sm text-slate-500">Setiap baris menggunakan satu kode anggaran dan standar biaya.</p>
                    </div>
                    <button type="button" @click="addRow()" class="min-h-11 rounded-xl border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                        + Tambah baris
                    </button>
                </div>

                @if ($kodeAnggarans->isEmpty() || $standarBiayas->isEmpty())
                    <p class="mt-5 rounded-xl bg-amber-50 p-4 text-sm text-amber-900">Tambahkan kode anggaran dan standar biaya sebelum membuat laporan.</p>
                @endif
                @error('rows') <p class="mt-3 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $message }}</p> @enderror

                <div class="mt-5 overflow-x-auto">
                    <table class="w-full min-w-[1150px] text-left text-xs">
                        <caption class="sr-only">Matriks rincian rencana perjalanan</caption>
                        <thead class="bg-slate-100 uppercase tracking-wide text-slate-600">
                            <tr>
                                <th scope="col" class="px-3 py-3">Kode anggaran</th>
                                <th scope="col" class="px-3 py-3">Standar biaya</th>
                                <th scope="col" class="px-3 py-3">Kegiatan</th>
                                <th scope="col" class="px-3 py-3">Tujuan</th>
                                <th scope="col" class="px-3 py-3">Jumlah OH</th>
                                <th scope="col" class="px-3 py-3">UH rencana</th>
                                <th scope="col" class="px-3 py-3">Representatif</th>
                                <th scope="col" class="px-3 py-3">Transport</th>
                                <th scope="col" class="px-3 py-3">Penginapan</th>
                                <th scope="col" class="px-3 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="(row, index) in rows" :key="index">
                                <tr>
                                    <td class="p-2">
                                        <select x-model="row.kode_anggaran_id" :name="`rows[${index}][kode_anggaran_id]`" required class="min-h-10 w-40 rounded-lg border-slate-300 text-xs">
                                            <option value="">Pilih kode</option>
                                            @foreach ($kodeAnggarans as $kode)
                                                <option value="{{ $kode->id }}">{{ $kode->kode_pok }} — {{ $kode->uraian }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="p-2">
                                        <select x-model="row.standar_biaya_id" @change="updateRate(row)" :name="`rows[${index}][standar_biaya_id]`" required class="min-h-10 w-40 rounded-lg border-slate-300 text-xs">
                                            <option value="">Pilih lokasi</option>
                                            @foreach ($standarBiayas as $standar)
                                                <option value="{{ $standar->id }}">{{ $standar->nama_kab_kota }} ({{ \App\Support\Uang::rupiah($standar->uang_harian) }}/hari)</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="p-2"><input x-model="row.kegiatan" :name="`rows[${index}][kegiatan]`" required class="min-h-10 w-36 rounded-lg border-slate-300 text-xs" aria-label="Kegiatan"></td>
                                    <td class="p-2"><input x-model="row.tujuan" :name="`rows[${index}][tujuan]`" required class="min-h-10 w-36 rounded-lg border-slate-300 text-xs" aria-label="Tujuan"></td>
                                    <td class="p-2"><input x-model.number="row.jumlah_oh" :name="`rows[${index}][jumlah_oh]`" type="number" min="1" required class="min-h-10 w-20 rounded-lg border-slate-300 text-xs" aria-label="Jumlah orang-hari"></td>
                                    <td class="whitespace-nowrap px-3 py-2 font-semibold text-slate-700" x-text="'Rp ' + Math.round(uangHarian(row)).toLocaleString('id-ID')"></td>
                                    <td class="p-2"><input x-model="row.representatif_rencana" :name="`rows[${index}][representatif_rencana]`" type="text" inputmode="numeric" data-currency-input min="0" class="min-h-10 w-32 rounded-lg border-slate-300 text-xs" aria-label="Representatif"></td>
                                    <td class="p-2"><input x-model="row.transport_rencana" :name="`rows[${index}][transport_rencana]`" type="text" inputmode="numeric" data-currency-input min="0" class="min-h-10 w-32 rounded-lg border-slate-300 text-xs" aria-label="Transport"></td>
                                    <td class="p-2"><input x-model="row.penginapan_rencana" :name="`rows[${index}][penginapan_rencana]`" type="text" inputmode="numeric" data-currency-input min="0" class="min-h-10 w-32 rounded-lg border-slate-300 text-xs" aria-label="Penginapan"></td>
                                    <td class="p-2">
                                        <button type="button" @click="rows.splice(index, 1)" :disabled="rows.length === 1" class="min-h-10 rounded-lg px-3 text-red-700 hover:bg-red-50 disabled:opacity-40" :aria-label="`Hapus baris ${index + 1}`">
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
                <p class="mt-3 text-xs text-slate-500">UH rencana dihitung ulang di server. Pengajuan ditolak jika total melebihi pagu.</p>
            </section>

            @unless ($isEditing)
                <section class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <h3 class="text-base font-semibold text-slate-900">Bukti perjalanan <span class="text-sm font-normal text-red-600">(wajib)</span></h3>
                            <p class="mt-1 max-w-2xl text-sm text-slate-600">Lampirkan file yang tersedia pada kolom yang sesuai. Setiap lampiran wajib diisi sebelum menyimpan laporan.</p>
                        </div>
                    </div>

                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        @foreach ([['Bukti tagihan hotel', 'BILL_HOTEL'], ['Tiket perjalanan', 'TIKET'], ['Foto kegiatan', 'FOTO'], ['Dokumen SPPD', 'SPPD_BERTTD']] as $index => [$label, $kind])
                            <div>
                                <input type="hidden" name="dokumen[{{ $index }}][jenis]" value="{{ $kind }}">
                                <label for="dokumen-{{ $index }}" class="mb-1.5 block text-sm font-medium text-slate-700">{{ $label }} <span class="text-red-600">*</span></label>
                                <input id="dokumen-{{ $index }}" name="dokumen[{{ $index }}][file]" type="file" required accept="{{ $kind === 'SPPD_BERTTD' ? 'image/jpeg,image/png,image/webp,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document' : 'image/jpeg,image/png,image/webp,application/pdf' }}" class="min-h-11 w-full rounded-lg border border-slate-300 bg-white p-2 text-sm text-slate-700 file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-200">
                            </div>
                        @endforeach
                    </div>
                    <p class="mt-3 text-xs text-slate-500">JPG, PNG, WebP, PDF; DOCX untuk dokumen SPPD. Maks. 5 MB per file.</p>
                </section>
            @endunless

            <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">
                @if ($asModal ?? false)
                    <button type="button" data-close-dialog class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 px-5 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-100">Batal</button>
                @else
                    <a href="{{ route('admin.perjalanan-dinas.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 px-5 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-100">Batal</a>
                @endif
                <button type="submit" class="min-h-11 rounded-lg bg-slate-900 px-6 text-sm font-medium text-white transition-colors hover:bg-slate-700">
                    {{ $isEditing ? 'Simpan perubahan' : 'Simpan sebagai draft' }}
                </button>
            </div>
        </form>
    </div>
