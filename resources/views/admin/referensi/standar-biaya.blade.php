    <div class="space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-3">
          <div>
            <p class="text-sm font-medium text-slate-700">Data referensi</p>
            <h2 class="mt-1 text-2xl font-bold text-slate-950">Standar biaya perjalanan</h2>
          </div>
          <button type="button" data-open-dialog="standar-biaya-dialog" class="inline-flex min-h-11 items-center rounded-lg bg-slate-900 px-4 text-sm font-medium text-white transition-colors hover:bg-slate-700">Tambah standar biaya</button>
        </div>
        <section class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">
            <form method="GET" class="mb-4 flex gap-2">
                <input type="hidden" name="jenis" value="{{ $section }}">
                <label for="q" class="sr-only">Cari standar biaya</label>
                <input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="Cari kabupaten/kota atau provinsi" class="min-h-11 flex-1 rounded-xl border-slate-300 text-sm">
                <button class="min-h-11 rounded-xl border border-slate-300 px-5 text-sm font-semibold">Cari</button>
            </form>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[650px] text-left text-sm">
                    <caption class="sr-only">Daftar standar biaya perjalanan</caption>
                    <thead class="bg-slate-100 text-xs uppercase text-slate-600">
                        <tr><th scope="col" class="px-4 py-3">Kabupaten/kota</th><th scope="col" class="px-4 py-3">Provinsi</th><th scope="col" class="px-4 py-3 text-right">Uang harian</th><th scope="col" class="px-4 py-3 text-right">Penginapan</th><th scope="col" class="px-4 py-3 text-right">Aksi</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($standarBiayas as $item)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $item->nama_kab_kota }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $item->provinsi }}</td>
                                <td class="px-4 py-3 text-right">{{ \App\Support\Uang::rupiah($item->uang_harian) }}</td>
                                <td class="px-4 py-3 text-right">{{ \App\Support\Uang::rupiah($item->penginapan) }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('admin.standar-biaya.edit', $item) }}" class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold">Ubah</a>
                                        <form method="POST" action="{{ route('admin.standar-biaya.destroy', $item) }}" onsubmit="return confirm('Hapus standar biaya ini?')">
                                            @csrf @method('DELETE')
                                            <button class="rounded-lg border border-rose-200 px-3 py-2 text-xs font-medium text-rose-700 transition-colors hover:bg-rose-50">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">Belum ada standar biaya.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $standarBiayas->links() }}</div>
        </section>
        @php $isEditing = $editing !== null; @endphp
        <dialog id="standar-biaya-dialog" aria-labelledby="standar-biaya-dialog-title" @if ($isEditing || $errors->any()) data-autoshow-dialog @endif class="travel-dialog m-auto w-[min(96vw,48rem)] max-w-none overflow-hidden rounded-xl border border-slate-200 bg-white p-0 shadow-2xl">
          <div class="max-h-[92dvh] overflow-y-auto p-5 sm:p-7">
            <div class="flex items-start justify-between gap-4">
                <h3 id="standar-biaya-dialog-title" class="font-semibold text-slate-900">{{ $isEditing ? 'Ubah standar biaya' : 'Tambah standar biaya' }}</h3>
                <button type="button" data-close-dialog class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-slate-500 transition-colors hover:bg-slate-100 hover:text-slate-900" aria-label="Tutup form">×</button>
            </div>
            <form method="POST" aria-labelledby="standar-biaya-dialog-title" action="{{ $isEditing ? route('admin.standar-biaya.update', $editing) : route('admin.standar-biaya.store') }}" class="mt-4 grid gap-4 md:grid-cols-2">
                @csrf
                @if ($isEditing) @method('PUT') @endif
                <div><label for="nama_kab_kota" class="mb-1 block text-sm font-medium">Kabupaten/kota</label><input id="nama_kab_kota" name="nama_kab_kota" required value="{{ old('nama_kab_kota', $editing?->nama_kab_kota) }}" class="min-h-11 w-full rounded-xl border-slate-300 text-sm"></div>
                <div><label for="provinsi" class="mb-1 block text-sm font-medium">Provinsi</label><input id="provinsi" name="provinsi" required value="{{ old('provinsi', $editing?->provinsi ?? 'Kalimantan Timur') }}" class="min-h-11 w-full rounded-xl border-slate-300 text-sm"></div>
                <div><label for="uang_harian" class="mb-1 block text-sm font-medium">Uang harian per orang/hari (Rp)</label><input id="uang_harian" name="uang_harian" type="number" min="0" step="0.01" required value="{{ old('uang_harian', $editing?->uang_harian) }}" class="min-h-11 w-full rounded-xl border-slate-300 text-sm"></div>
                <div><label for="penginapan" class="mb-1 block text-sm font-medium">Batas penginapan per malam (Rp)</label><input id="penginapan" name="penginapan" type="number" min="0" step="0.01" required value="{{ old('penginapan', $editing?->penginapan) }}" class="min-h-11 w-full rounded-xl border-slate-300 text-sm"></div>
                <div class="flex gap-2 md:col-span-2">
                    <button type="submit" class="min-h-11 rounded-lg bg-slate-900 px-5 text-sm font-medium text-white transition-colors hover:bg-slate-700">{{ $isEditing ? 'Simpan perubahan' : 'Tambah data' }}</button>
                    @if ($isEditing)<a href="{{ route('admin.standar-biaya.index') }}" class="inline-flex min-h-11 items-center rounded-xl border border-slate-300 px-4 text-sm font-semibold">Batal</a>@endif
                </div>
            </form>
          </div>
        </dialog>
    </div>
