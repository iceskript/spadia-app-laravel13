<?php

namespace App\Http\Controllers;

use App\Enums\JenisDokumen;
use App\Enums\StatusPerjalanan;
use App\Enums\StatusVerifikasi;
use App\Enums\UserRole;
use App\Http\Requests\StorePerjalananDinasRequest;
use App\Http\Requests\UpdatePerjalananDinasRequest;
use App\Http\Requests\UpdateRealisasiRequest;
use App\Http\Requests\VerifikasiPerjalananRequest;
use App\Models\Dokumen;
use App\Models\KodeAnggaran;
use App\Models\PerjalananDinas;
use App\Models\StandarBiaya;
use App\Models\User;
use App\Models\Verifikasi;
use App\Notifications\PerjalananDinasNotification;
use App\Services\PerjalananDinasService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Shared\Converter;
use RuntimeException;
use Throwable;

class PerjalananDinasController extends Controller
{
    public function __construct(private readonly PerjalananDinasService $perjalananDinasService) {}

    public function index(Request $request)
    {
        $perjalananDinas = PerjalananDinas::with(['pelaksana', 'barisMatriks', 'verifikasiTerbaru'])
            ->when($request->filled('q'), function (Builder $query) use ($request) {
                $query->where(function (Builder $query) use ($request) {
                    $query->where('no_st', 'like', '%'.$request->string('q').'%')
                        ->orWhere('perihal', 'like', '%'.$request->string('q').'%')
                        ->orWhereHas('pelaksana', fn (Builder $pelaksana) => $pelaksana
                            ->where('nama', 'like', '%'.$request->string('q').'%'));
                });
            })
            ->when($request->filled('status'), fn (Builder $query) => $query
                ->where('status', $request->string('status')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.perjalanan-dinas.index', [
            'perjalananDinas' => $perjalananDinas,
            'draftPerjalanan' => new PerjalananDinas,
            'kodeAnggarans' => KodeAnggaran::orderBy('kode_pok')->get(),
            'standarBiayas' => StandarBiaya::orderBy('nama_kab_kota')->get(),
            'pelaksana' => User::where('role', UserRole::USER->value)
                ->where('is_active', true)->orderBy('nama')->get(),
        ]);
    }

    public function create()
    {
        return redirect()->route('admin.perjalanan-dinas.index', ['buat' => 1]);
    }

    public function store(StorePerjalananDinasRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $rows = $validated['rows'];
        $documents = $validated['dokumen'] ?? [];
        unset($validated['rows'], $validated['dokumen']);

        $storedPaths = [];
        try {
            DB::transaction(function () use ($validated, $rows, $documents, &$storedPaths) {
                $perjalananDinas = PerjalananDinas::create([
                    ...$validated,
                    'status' => StatusPerjalanan::DRAFT,
                ]);

                $this->perjalananDinasService->simpanBarisMatriks($perjalananDinas, $rows);

                foreach ($documents as $item) {
                    if (empty($item['file'])) {
                        continue;
                    }

                    $path = $item['file']->store('bukti/perjalanan/'.$perjalananDinas->id, 'local');
                    if (! $path) {
                        throw new RuntimeException('Bukti perjalanan gagal disimpan.');
                    }
                    $storedPaths[] = $path;

                    Dokumen::create([
                        'perjalanan_id' => $perjalananDinas->id,
                        'jenis' => $item['jenis'],
                        'file_path' => $path,
                    ]);
                }
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($storedPaths);
            throw $exception;
        }

        return redirect()->route('admin.perjalanan-dinas.index')
            ->with('success', 'Laporan perjalanan dinas berhasil dibuat.');
    }

    public function edit(PerjalananDinas $perjalananDina)
    {
        abort_unless($perjalananDina->status === StatusPerjalanan::DRAFT, 403);

        $perjalananDina->load('barisMatriks.standarBiaya');

        return view('admin.perjalanan-dinas.form', [
            'perjalananDinas' => $perjalananDina,
            'kodeAnggarans' => KodeAnggaran::orderBy('kode_pok')->get(),
            'standarBiayas' => StandarBiaya::orderBy('nama_kab_kota')->get(),
            'pelaksana' => User::where('role', UserRole::USER->value)
                ->where('is_active', true)
                ->orderBy('nama')
                ->get(),
        ]);
    }

    public function admin_show(PerjalananDinas $perjalananDina)
    {
        $perjalananDina->load([
            'pelaksana',
            'barisMatriks.kodeAnggaran',
            'barisMatriks.standarBiaya',
            'dokumen',
            'verifikasiTerbaru.verifikator',
            'verifikasi',
        ]);

        return view('admin.perjalanan-dinas.show', compact('perjalananDina'));
    }

    public function update(UpdatePerjalananDinasRequest $request, PerjalananDinas $perjalananDina): RedirectResponse
    {
        abort_unless($perjalananDina->status === StatusPerjalanan::DRAFT, 403);

        $validated = $request->validated();
        $rows = $validated['rows'];
        unset($validated['rows']);

        DB::transaction(function () use ($perjalananDina, $validated, $rows) {
            $perjalananDina->update($validated);
            $perjalananDina->barisMatriks()->delete();
            $this->perjalananDinasService->simpanBarisMatriks($perjalananDina, $rows);
        });

        return redirect()->route('admin.perjalanan-dinas.index')
            ->with('success', 'Laporan perjalanan dinas berhasil diperbarui.');
    }

    public function destroy(PerjalananDinas $perjalananDina): RedirectResponse
    {
        abort_unless($perjalananDina->status === StatusPerjalanan::DRAFT, 403);
        $perjalananDina->delete();

        return back()->with('success', 'Draft perjalanan dinas berhasil dihapus.');
    }

    public function terbitkan(PerjalananDinas $perjalananDina): RedirectResponse
    {
        abort_unless($perjalananDina->status === StatusPerjalanan::DRAFT, 403);
        $perjalananDina->update(['status' => StatusPerjalanan::BERJALAN]);
        $perjalananDina->pelaksana->notify(new PerjalananDinasNotification(
            'Surat tugas '.$perjalananDina->no_st.' sudah dapat diisi realisasinya.',
            route('perjalanan-detail', $perjalananDina),
        ));

        return back()->with('success', 'Surat tugas berhasil diterbitkan.');
    }

    public function user_index(Request $request)
    {
        $perjalananDinas = auth()->user()->perjalananDinas()
            ->with(['barisMatriks', 'dokumen', 'verifikasiTerbaru'])
            ->when($request->filled('status'), fn (Builder $query) => $query
                ->where('status', $request->string('status')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('user.perjalanan.index', compact('perjalananDinas'));
    }

    public function user_show(PerjalananDinas $perjalananDina)
    {
        abort_unless($perjalananDina->pelaksana_id === auth()->id(), 403);
        $perjalananDina->load([
            'barisMatriks.kodeAnggaran',
            'barisMatriks.standarBiaya',
            'dokumen',
            'verifikasiTerbaru.verifikator',
            'verifikasi',
        ]);

        return view('user.perjalanan.show', compact('perjalananDina'));
    }

    public function update_realisasi(
        UpdateRealisasiRequest $request,
        PerjalananDinas $perjalananDina,
    ): RedirectResponse {
        abort_unless($perjalananDina->pelaksana_id === auth()->id(), 403);
        abort_unless($perjalananDina->status === StatusPerjalanan::BERJALAN, 403);
        abort_if(
            $perjalananDina->verifikasiTerbaru?->status === StatusVerifikasi::PENDING,
            409,
            'Realisasi tidak dapat diubah saat laporan sedang diverifikasi.',
        );

        $validated = $request->validated();
        $barisIds = $perjalananDina->barisMatriks()->pluck('id')->all();
        $submittedIds = array_map('intval', array_keys($validated['rows']));
        if (array_diff($submittedIds, $barisIds) || array_diff($barisIds, $submittedIds)) {
            throw ValidationException::withMessages([
                'rows' => 'Data realisasi tidak sesuai dengan baris rencana perjalanan.',
            ]);
        }

        $storedPaths = [];

        try {
            DB::transaction(function () use ($validated, $perjalananDina, &$storedPaths) {
                foreach ($validated['rows'] as $id => $row) {
                    $perjalananDina->barisMatriks()
                        ->whereKey($id)
                        ->firstOrFail()
                        ->update([
                            'uh_realisasi' => $row['uh_realisasi'] ?? null,
                            'transport_realisasi' => $row['transport_realisasi'] ?? null,
                            'penginapan_realisasi' => $row['penginapan_realisasi'] ?? null,
                            'catatan_realisasi' => $row['catatan_realisasi'] ?? null,
                        ]);
                }

                foreach ($validated['dokumen'] ?? [] as $item) {
                    if (empty($item['file'])) {
                        continue;
                    }

                    $file = $item['file'];
                    $path = $file->store('bukti/perjalanan/'.$perjalananDina->id, 'local');
                    if (! $path) {
                        throw new RuntimeException('Bukti perjalanan gagal disimpan.');
                    }
                    $storedPaths[] = $path;

                    Dokumen::create([
                        'perjalanan_id' => $perjalananDina->id,
                        'jenis' => $item['jenis'],
                        'file_path' => $path,
                    ]);
                }
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($storedPaths);
            throw $exception;
        }

        return back()->with('success', 'Realisasi dan bukti berhasil disimpan.');
    }

    public function submit_verifikasi(PerjalananDinas $perjalananDina): RedirectResponse
    {
        abort_unless($perjalananDina->pelaksana_id === auth()->id(), 403);
        abort_unless($perjalananDina->status === StatusPerjalanan::BERJALAN, 403);
        abort_if($perjalananDina->dokumen()->doesntExist(), 422, 'Unggah minimal satu bukti sebelum mengajukan verifikasi.');

        $latest = $perjalananDina->verifikasiTerbaru;
        abort_if($latest?->status === StatusVerifikasi::PENDING, 409, 'Laporan sedang menunggu verifikasi.');
        abort_if($latest?->status === StatusVerifikasi::DISETUJUI, 409, 'Laporan ini sudah disetujui.');

        DB::transaction(function () use ($perjalananDina) {
            Verifikasi::create([
                'perjalanan_id' => $perjalananDina->id,
                'verifikator_id' => null,
                'status' => StatusVerifikasi::PENDING,
            ]);

            User::where('role', UserRole::KEUANGAN->value)
                ->where('is_active', true)
                ->get()
                ->each(fn (User $user) => $user->notify(new PerjalananDinasNotification(
                    'Laporan '.$perjalananDina->no_st.' menunggu verifikasi.',
                    route('verifikasi.index'),
                )));
        });

        return back()->with('success', 'Laporan berhasil diajukan untuk verifikasi.');
    }

    public function verifikasi_index()
    {
        abort_unless(in_array(auth()->user()?->role, [UserRole::ADMIN, UserRole::KEUANGAN], true), 403);

        $verifikasi = Verifikasi::with([
            'perjalananDinas.pelaksana',
            'perjalananDinas.barisMatriks.kodeAnggaran',
            'perjalananDinas.barisMatriks.standarBiaya',
            'perjalananDinas.dokumen',
        ])
            ->where('status', StatusVerifikasi::PENDING->value)
            ->latest()
            ->paginate(10);

        return view('keuangan.verifikasi', compact('verifikasi'));
    }

    public function verifikasi_aksi(
        VerifikasiPerjalananRequest $request,
        PerjalananDinas $perjalananDina,
        string $action,
    ): RedirectResponse {
        abort_unless(auth()->user()?->role === UserRole::KEUANGAN, 403);
        abort_unless(in_array($action, ['setujui', 'revisi'], true), 404);

        DB::transaction(function () use ($request, $perjalananDina, $action) {
            $perjalanan = PerjalananDinas::query()->lockForUpdate()->findOrFail($perjalananDina->id);
            $verifikasi = $perjalanan->verifikasi()
                ->where('status', StatusVerifikasi::PENDING->value)
                ->lockForUpdate()
                ->firstOrFail();

            $verifikasi->update([
                'status' => $action === 'setujui'
                    ? StatusVerifikasi::DISETUJUI
                    : StatusVerifikasi::REVISI,
                'verifikator_id' => auth()->id(),
                'verified_at' => now(),
                'catatan' => $request->validated('catatan'),
            ]);

            if ($action === 'setujui') {
                $perjalanan->update(['status' => StatusPerjalanan::SELESAI]);
            }

            $perjalanan->pelaksana->notify(new PerjalananDinasNotification(
                $action === 'setujui'
                    ? 'Laporan '.$perjalanan->no_st.' telah disetujui.'
                    : 'Laporan '.$perjalanan->no_st.' perlu direvisi.',
                route('perjalanan-detail', $perjalanan),
            ));
        });

        return back()->with(
            'success',
            $action === 'setujui' ? 'Laporan berhasil disetujui.' : 'Permintaan revisi berhasil dikirim.',
        );
    }

    public function download_dokumen(Dokumen $dokumen)
    {
        $perjalananDinas = $dokumen->perjalanan;
        abort_unless(
            auth()->user()->role !== UserRole::USER
                || $perjalananDinas->pelaksana_id === auth()->id(),
            403,
        );
        abort_unless(Storage::disk('local')->exists($dokumen->file_path), 404);

        return Storage::disk('local')->download($dokumen->file_path);
    }

    public function cetak(PerjalananDinas $perjalananDina)
    {
        $perjalananDina->load([
            'pelaksana',
            'barisMatriks.kodeAnggaran',
            'barisMatriks.standarBiaya',
            'dokumen',
            'verifikasiTerbaru',
        ]);

        abort_unless(
            $perjalananDina->verifikasiTerbaru?->status === StatusVerifikasi::DISETUJUI,
            403,
            'PDF hanya tersedia untuk laporan yang sudah disetujui.',
        );

        $gambarBase64 = [];
        foreach ($perjalananDina->dokumen as $dokumen) {
            $extension = strtolower(pathinfo($dokumen->file_path, PATHINFO_EXTENSION));
            if (! in_array($extension, ['jpg', 'jpeg', 'png'], true)
                || ! Storage::disk('private')->exists($dokumen->file_path)) {
                continue;
            }

            $fileContent = Storage::disk('private')->get($dokumen->file_path);
            $mimeSubtype = $extension === 'jpg' ? 'jpeg' : $extension;
            $gambarBase64[$dokumen->id] = 'data:image/'.$mimeSubtype.';base64,'.base64_encode($fileContent);
        }

        return Pdf::loadView('pdf.perjalanan-dinas', compact('perjalananDina', 'gambarBase64'))
            ->setPaper('a4')
            ->download('laporan-'.$perjalananDina->no_st.'.pdf');
    }

    public function exportDocx(int $id)
    {
        $perjalanan = PerjalananDinas::with(['pelaksana', 'barisMatriks.kodeAnggaran'])
            ->findOrFail($id);
        abort_unless(
            in_array(auth()->user()->role, [UserRole::ADMIN, UserRole::KEUANGAN], true)
                || $perjalanan->pelaksana_id === auth()->id(),
            403,
        );

        $phpWord = new PhpWord;
        $phpWord->setDefaultFontName('Times New Roman');
        $phpWord->setDefaultFontSize(12);
        $phpWord->setDefaultParagraphStyle(['lineHeight' => 1.5, 'spaceAfter' => 0]);

        $section = $phpWord->addSection([
            'paperSize' => 'A4',
            'marginTop' => Converter::cmToTwip(4),
            'marginLeft' => Converter::cmToTwip(4),
            'marginBottom' => Converter::cmToTwip(3),
            'marginRight' => Converter::cmToTwip(3),
        ]);

        $header = $section->addHeader();
        $logoPath = public_path('images/logo-bps.png');
        if (is_file($logoPath)) {
            $header->addImage($logoPath, ['width' => 48, 'height' => 48, 'alignment' => 'left']);
        }
        $header->addText(
            'BADAN PUSAT STATISTIK PROVINSI KALIMANTAN TIMUR',
            ['bold' => true, 'size' => 14],
            ['alignment' => 'center'],
        );

        $section->addText('Nomor: '.$perjalanan->no_st, [], ['alignment' => 'center']);
        $section->addText('SURAT TUGAS', ['bold' => true, 'size' => 14], ['alignment' => 'center']);
        $section->addTextBreak();

        $table = $section->addTable([
            'borderSize' => 6,
            'borderColor' => '444444',
            'cellMargin' => 65,
        ]);
        $columnWidths = [1000, 1250, 1000, 400, 950, 950, 950, 1100];
        $headings = ['Kode Anggaran', 'Kegiatan', 'Tujuan', 'OH', 'UH', 'Transport', 'Penginapan', 'Total'];
        $table->addRow();
        foreach ($headings as $index => $heading) {
            $table->addCell($columnWidths[$index])->addText($heading, ['bold' => true, 'size' => 8]);
        }

        foreach ($perjalanan->barisMatriks as $baris) {
            $totalSen = Uang::keSen($baris->uh_rencana)
                + Uang::keSen($baris->representatif_rencana)
                + Uang::keSen($baris->transport_rencana)
                + Uang::keSen($baris->penginapan_rencana);
            $values = [
                $baris->kodeAnggaran?->kode_pok ?? '-',
                $baris->kegiatan,
                $baris->tujuan,
                (string) $baris->jumlah_oh,
                Uang::rupiah($baris->uh_rencana),
                Uang::rupiah($baris->transport_rencana),
                Uang::rupiah($baris->penginapan_rencana),
                Uang::rupiahDariSen($totalSen),
            ];
            $table->addRow();
            foreach ($values as $index => $value) {
                $table->addCell($columnWidths[$index])->addText($value, ['size' => 8]);
            }
        }

        $section->addTextBreak(2);
        $signatures = $section->addTable(['borderSize' => 0, 'cellMargin' => 100]);
        $signatures->addRow();
        $signatures->addCell(3800)->addText('Pelaksana');
        $signatures->addCell(3800)->addText('Verifikator');
        $signatures->addRow();
        $signatures->addCell(3800)->addTextBreak(5);
        $signatures->addCell(3800)->addTextBreak(5);
        $signatures->addRow();
        $signatures->addCell(3800)->addText($perjalanan->pelaksana->nama, ['bold' => true]);
        $signatures->addCell(3800)->addText('________________________', ['bold' => true]);

        $filename = 'template-surat-tugas-'.$perjalanan->id.'.docx';
        $headers = [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ];

        return response()->streamDownload(
            fn () => IOFactory::createWriter($phpWord, 'Word2007')->save('php://output'),
            $filename,
            $headers,
        );
    }

}
