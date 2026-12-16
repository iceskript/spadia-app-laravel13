<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan {{ $perjalananDina->no_st }}</title>
    <style>
        @page { margin: 4cm 3cm 3cm 4cm; }
        body { font-family: "Times New Roman", serif; font-size: 12pt; line-height: 1.5; color: #111; }
        h1, h2, p { margin: 0 0 10pt; }
        h1 { font-size: 14pt; text-align: center; text-transform: uppercase; }
        h2 { font-size: 12pt; margin-top: 16pt; }
        table { border-collapse: collapse; width: 100%; margin-top: 8pt; }
        th, td { border: 1px solid #444; padding: 5pt; vertical-align: top; }
        th { text-align: center; }
        .right { text-align: right; white-space: nowrap; }
        .small { font-size: 10pt; }
    </style>
</head>
<body>
    <h1>Laporan Perjalanan Dinas</h1>
    <p style="text-align:center">Surat Tugas {{ $perjalananDina->no_st }}</p>

    <h2>Informasi Surat</h2>
    <table>
        <tbody>
            <tr><th>Nomor surat</th><td>{{ $perjalananDina->no_st }}</td></tr>
            <tr><th>Perihal</th><td>{{ $perjalananDina->perihal }}</td></tr>
            <tr><th>Pelaksana</th><td>{{ $perjalananDina->pelaksana->nama }} (NIP {{ $perjalananDina->pelaksana->nip }})</td></tr>
            <tr><th>Tanggal</th><td>{{ $perjalananDina->tanggal_mulai->format('d F Y') }} sampai {{ $perjalananDina->tanggal_selesai->format('d F Y') }}</td></tr>
        </tbody>
    </table>

    <h2>Rencana dan Realisasi</h2>
    <table>
        <thead>
            <tr><th>Kegiatan / Tujuan</th><th>Orang-hari</th><th>Uang harian<br>Rencana / Realisasi</th><th>Transport<br>Rencana / Realisasi</th><th>Penginapan<br>Rencana / Realisasi</th></tr>
        </thead>
        <tbody>
            @foreach ($perjalananDina->barisMatriks as $baris)
                <tr>
                    <td>{{ $baris->kegiatan }}<br><span class="small">{{ $baris->tujuan }}</span></td>
                    <td class="right">{{ $baris->jumlah_oh }}</td>
                    <td class="right">{{ \App\Support\Uang::rupiah($baris->uh_rencana) }}<br>{{ \App\Support\Uang::rupiah($baris->uh_realisasi) }}</td>
                    <td class="right">{{ \App\Support\Uang::rupiah($baris->transport_rencana) }}<br>{{ \App\Support\Uang::rupiah($baris->transport_realisasi) }}</td>
                    <td class="right">{{ \App\Support\Uang::rupiah($baris->penginapan_rencana) }}<br>{{ \App\Support\Uang::rupiah($baris->penginapan_realisasi) }}</td>
                </tr>
                @if ($baris->catatan_realisasi)
                    <tr><td colspan="5"><strong>Catatan realisasi:</strong> {{ $baris->catatan_realisasi }}</td></tr>
                @endif
            @endforeach
            <tr><th colspan="2">Total</th><th colspan="3">{{ \App\Support\Uang::rupiahDariSen($perjalananDina->total_realisasi) }}</th></tr>
        </tbody>
    </table>

    <h2>Daftar Bukti</h2>
    <table>
        <thead><tr><th>Jenis</th><th>Bukti</th></tr></thead>
        <tbody>
            @foreach ($perjalananDina->dokumen as $dokumen)
                <tr>
                    <td>{{ $dokumen->jenis->value }}</td>
                    <td>
                        @if (!empty($gambarBase64[$dokumen->id] ?? null))
                            <img src="{{ $gambarBase64[$dokumen->id] }}" alt="Bukti {{ $dokumen->jenis->value }}" style="max-width: 100%; max-height: 200px;">
                        @else
                            {{ basename($dokumen->file_path) }}
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p style="margin-top:16pt"><strong>Catatan verifikator:</strong> {{ $perjalananDina->verifikasiTerbaru->catatan }}</p>
</body>
</html>
