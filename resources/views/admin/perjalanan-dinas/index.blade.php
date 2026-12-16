<x-app-layout headerTitle="Perjalanan Dinas">
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-medium text-slate-700">Administrasi perjalanan</p>
                <h2 class="mt-1 text-2xl font-bold text-slate-950">Laporan perjalanan dinas</h2>
                <p class="mt-1 text-sm text-slate-500">Buat surat tugas, pantau status, dan kelola draft.</p>
            </div>
            <button type="button" data-open-dialog="create-report-dialog"
                    class="inline-flex min-h-11 items-center justify-center rounded-lg bg-slate-900 px-5 text-sm font-medium text-white transition-colors hover:bg-slate-700">
                Buat laporan
            </button>
        </div>

        <dialog id="create-report-dialog" aria-labelledby="create-report-title"
                @if (request()->boolean('buat') || $errors->any()) data-autoshow-dialog open @endif
                class="travel-dialog m-auto w-[min(96vw,76rem)] max-w-none overflow-hidden rounded-xl border border-slate-200 bg-white p-0 shadow-2xl">
            <div class="max-h-[92dvh] overflow-y-auto p-4 sm:p-6">
                <div class="mb-5 flex items-start justify-between gap-4 border-b border-slate-200 pb-4">
                    <div>
                        <h1 id="create-report-title" class="text-xl font-semibold text-slate-950">Buat laporan perjalanan dinas</h1>
                        <p class="mt-1 text-sm text-slate-600">Simpan dahulu sebagai draft; Anda dapat melengkapi bukti nanti.</p>
                    </div>
                    <button type="button" data-close-dialog class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-slate-500 transition-colors hover:bg-slate-100 hover:text-slate-900" aria-label="Tutup form">×</button>
                </div>
                @include('admin.perjalanan-dinas._form', ['perjalananDinas' => $draftPerjalanan, 'asModal' => true])
            </div>
        </dialog>

        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <form method="GET" class="grid gap-3 sm:grid-cols-[1fr_12rem_auto]">
                <label class="sr-only" for="q">Cari laporan</label>
                <input id="q" name="q" value="{{ request('q') }}" type="search"
                       placeholder="Cari nomor surat, perihal, atau pelaksana"
                       class="min-h-11 rounded-xl border-slate-300 text-sm focus:border-slate-500 focus:ring-slate-500">
                <label class="sr-only" for="status">Filter status</label>
                <select id="status" name="status" class="min-h-11 rounded-xl border-slate-300 text-sm">
                    <option value="">Semua status</option>
                    @foreach (\App\Enums\StatusPerjalanan::cases() as $status)
                        <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->value }}</option>
                    @endforeach
                </select>
                <button class="min-h-11 rounded-xl border border-slate-300 px-5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Cari
                </button>
            </form>

            <div class="mt-5 overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <caption class="sr-only">Daftar laporan perjalanan dinas</caption>
                    <thead class="bg-slate-100 text-xs uppercase tracking-wide text-slate-600">
                        <tr>
                            <th scope="col" class="rounded-l-lg px-4 py-3">Nomor surat</th>
                            <th scope="col" class="px-4 py-3">Pelaksana</th>
                            <th scope="col" class="px-4 py-3">Jadwal</th>
                            <th scope="col" class="px-4 py-3 text-right">Total rencana</th>
                            <th scope="col" class="px-4 py-3">Status</th>
                            <th scope="col" class="rounded-r-lg px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($perjalananDinas as $laporan)
                            <tr>
                                <td class="px-4 py-4">
                                    <p class="font-semibold text-slate-900">{{ $laporan->no_st }}</p>
                                    <p class="mt-1 max-w-xs truncate text-xs text-slate-500">{{ $laporan->perihal }}</p>
                                </td>
                                <td class="px-4 py-4 text-slate-700">{{ $laporan->pelaksana->nama }}</td>
                                <td class="px-4 py-4 text-slate-600">
                                    {{ $laporan->tanggal_mulai->format('d M Y') }} – {{ $laporan->tanggal_selesai->format('d M Y') }}
                                </td>
                                <td class="px-4 py-4 text-right font-medium text-slate-800">
                                    {{ \App\Support\Uang::rupiahDariSen($laporan->total_rencana) }}
                                </td>
                                <td class="px-4 py-4">
                                    <x-status-badge :status="$laporan->status->value" />
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('admin.perjalanan-dinas.show', $laporan) }}"
                                           class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            Detail
                                        </a>
                                        @if ($laporan->status === \App\Enums\StatusPerjalanan::DRAFT)
                                            <a href="{{ route('admin.perjalanan-dinas.edit', $laporan) }}"
                                               class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                                Ubah
                                            </a>
                                            <form method="POST" action="{{ route('admin.perjalanan-dinas.terbitkan', $laporan) }}" data-confirm="Terbitkan laporan ini agar pelaksana dapat mengisi realisasi?">
                                                @csrf
                                                <button class="rounded-lg bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-700">
                                                    Terbitkan
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.perjalanan-dinas.destroy', $laporan) }}" data-confirm="Hapus draft ini? Tindakan ini tidak dapat dibatalkan.">
                                                @csrf
                                                @method('DELETE')
                                                <button class="rounded-lg px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-50">
                                                    Hapus
                                                </button>
                                            </form>
                                        @elseif ($laporan->verifikasiTerbaru?->status === \App\Enums\StatusVerifikasi::DISETUJUI)
                                            <a href="{{ route('perjalanan-dinas.pdf', $laporan) }}"
                                               class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                                Cetak PDF
                                            </a>
                                        @else
                                            <span class="px-3 py-2 text-xs text-slate-400">—</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-12 text-center text-slate-500">Belum ada laporan perjalanan dinas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $perjalananDinas->links() }}</div>
        </div>
    </div>
</x-app-layout>
