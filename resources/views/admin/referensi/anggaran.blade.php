    @php
        $isEditing = $editing !== null;
        $terpakai = $isEditing
            ? \App\Support\Uang::keSen($editing->terpakai_uh ?? 0)
                + \App\Support\Uang::keSen($editing->terpakai_representatif ?? 0)
                + \App\Support\Uang::keSen($editing->terpakai_transport ?? 0)
                + \App\Support\Uang::keSen($editing->terpakai_penginapan ?? 0)
            : 0;
    @endphp
    <div class="space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-3">
          <div>
            <p class="text-sm font-medium text-slate-700">Data referensi</p>
            <h2 class="mt-1 text-2xl font-bold text-slate-950">Kode anggaran</h2>
          </div>
          <button type="button" data-open-dialog="kode-anggaran-dialog" class="inline-flex min-h-11 items-center rounded-lg bg-slate-900 px-4 text-sm font-medium text-white transition-colors hover:bg-slate-700">Tambah kode</button>
        </div>

        <section class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">
            <form method="GET" class="mb-4 flex flex-col gap-2 sm:flex-row">
                <input type="hidden" name="jenis" value="{{ $section }}">
                <label for="q" class="sr-only">Cari kode anggaran</label>
                <input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="Cari kode atau uraian"
                       class="min-h-11 flex-1 rounded-xl border-slate-300 text-sm">
                <button class="min-h-11 rounded-xl border border-slate-300 px-5 text-sm font-semibold">Cari</button>
            </form>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] text-left text-sm">
                    <caption class="sr-only">Data kode dan pagu anggaran</caption>
                    <thead class="bg-slate-100 text-xs uppercase text-slate-600">
                        <tr>
                            <th scope="col" class="px-4 py-3">Kode POK</th>
                            <th scope="col" class="px-4 py-3">Uraian</th>
                            <th scope="col" class="px-4 py-3 text-right">Pagu</th>
                            <th scope="col" class="px-4 py-3 text-right">Terpakai</th>
                            <th scope="col" class="px-4 py-3 text-right">Sisa</th>
                            <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($kodeAnggarans as $kode)
                            @php
                                $terpakaiKode = \App\Support\Uang::keSen($kode->terpakai_uh ?? 0)
                                    + \App\Support\Uang::keSen($kode->terpakai_representatif ?? 0)
                                    + \App\Support\Uang::keSen($kode->terpakai_transport ?? 0)
                                    + \App\Support\Uang::keSen($kode->terpakai_penginapan ?? 0);
                            @endphp
                            <tr>
                                <td class="px-4 py-3 font-semibold">{{ $kode->kode_pok }}</td>
                                <td class="px-4 py-3 text-slate-700">{{ $kode->uraian }}</td>
                                <td class="px-4 py-3 text-right">{{ \App\Support\Uang::rupiah($kode->pagu_anggaran) }}</td>
                                <td class="px-4 py-3 text-right">{{ \App\Support\Uang::rupiahDariSen($terpakaiKode) }}</td>
                                <td class="px-4 py-3 text-right">{{ \App\Support\Uang::rupiahDariSen(\App\Support\Uang::keSen($kode->pagu_anggaran) - $terpakaiKode) }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('admin.kode-anggaran.edit', $kode) }}" class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold">Ubah</a>
                                        <form method="POST" action="{{ route('admin.kode-anggaran.destroy', $kode) }}" onsubmit="return confirm('Hapus kode anggaran ini?')">
                                            @csrf @method('DELETE')
                                            <button class="rounded-lg border border-rose-200 px-3 py-2 text-xs font-medium text-rose-700 transition-colors hover:bg-rose-50">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">Belum ada data anggaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $kodeAnggarans->links() }}</div>
        </section>

        <dialog id="kode-anggaran-dialog" aria-labelledby="kode-anggaran-dialog-title" @if ($isEditing || $errors->any()) data-autoshow-dialog @endif class="travel-dialog m-auto w-[min(96vw,56rem)] max-w-none overflow-hidden rounded-xl border border-slate-200 bg-white p-0 shadow-2xl">
          <div class="max-h-[92dvh] overflow-y-auto p-5 sm:p-7">
            <div class="flex items-start justify-between gap-4">
                <h3 id="kode-anggaran-dialog-title" class="font-semibold text-slate-900">{{ $isEditing ? 'Ubah kode anggaran' : 'Tambah kode anggaran' }}</h3>
                <button type="button" data-close-dialog class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-slate-500 transition-colors hover:bg-slate-100 hover:text-slate-900" aria-label="Tutup form">×</button>
            </div>
            <form method="POST" aria-labelledby="kode-anggaran-dialog-title" action="{{ $isEditing ? route('admin.kode-anggaran.update', $editing) : route('admin.kode-anggaran.store') }}" class="mt-4 grid gap-4 md:grid-cols-3">
                @csrf
                @if ($isEditing) @method('PUT') @endif
                <div>
                    <label for="kode_pok" class="mb-1 block text-sm font-medium">Kode POK</label>
                    <input id="kode_pok" name="kode_pok" required value="{{ old('kode_pok', $editing?->kode_pok) }}" class="min-h-11 w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label for="uraian" class="mb-1 block text-sm font-medium">Uraian</label>
                    <input id="uraian" name="uraian" required value="{{ old('uraian', $editing?->uraian) }}" class="min-h-11 w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label for="pagu_anggaran" class="mb-1 block text-sm font-medium">Pagu anggaran (Rp)</label>
                    <input id="pagu_anggaran" name="pagu_anggaran" type="number" min="0" step="0.01" required value="{{ old('pagu_anggaran', $editing?->pagu_anggaran) }}" class="min-h-11 w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div class="flex gap-2 md:col-span-3">
                    <button type="submit" class="min-h-11 rounded-lg bg-slate-900 px-5 text-sm font-medium text-white transition-colors hover:bg-slate-700">{{ $isEditing ? 'Simpan perubahan' : 'Tambah data' }}</button>
                    @if ($isEditing)<a href="{{ route('admin.kode-anggaran.index') }}" class="inline-flex min-h-11 items-center rounded-xl border border-slate-300 px-4 text-sm font-semibold">Batal</a>@endif
                </div>
            </form>
          </div>
        </dialog>
    </div>
