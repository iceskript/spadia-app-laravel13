<?php

namespace App\Services;

use App\Models\BarisMatriks;
use App\Models\KodeAnggaran;
use App\Models\PerjalananDinas;
use App\Models\StandarBiaya;
use App\Support\Uang;
use Illuminate\Validation\ValidationException;

class PerjalananDinasService
{
    public function simpanBarisMatriks(PerjalananDinas $perjalananDinas, array $rows): void
    {
        $grouped = [];
        $prepared = [];

        foreach ($rows as $row) {
            $standarBiaya = StandarBiaya::findOrFail($row['standar_biaya_id']);
            $uh = Uang::keSen($standarBiaya->uang_harian) * (int) $row['jumlah_oh'];
            $representatif = Uang::keSen($row['representatif_rencana'] ?? 0);
            $transport = Uang::keSen($row['transport_rencana'] ?? 0);
            $penginapan = Uang::keSen($row['penginapan_rencana'] ?? 0);
            $grouped[$row['kode_anggaran_id']] = ($grouped[$row['kode_anggaran_id']] ?? 0)
                + $uh + $representatif + $transport + $penginapan;
            $prepared[] = [
                ...$row,
                'perjalanan_id' => $perjalananDinas->id,
                'uh_rencana' => Uang::dariSen($uh),
                'representatif_rencana' => Uang::dariSen($representatif),
                'transport_rencana' => Uang::dariSen($transport),
                'penginapan_rencana' => Uang::dariSen($penginapan),
            ];
        }

        $codes = KodeAnggaran::whereKey(array_keys($grouped))
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        foreach ($grouped as $kodeId => $totalRencana) {
            $kodeAnggaran = $codes->get($kodeId);
            $terpakai = BarisMatriks::where('kode_anggaran_id', $kodeId)
                ->where('perjalanan_id', '!=', $perjalananDinas->id)
                ->get()
                ->sum(fn (BarisMatriks $baris) => Uang::keSen($baris->uh_rencana)
                    + Uang::keSen($baris->representatif_rencana)
                    + Uang::keSen($baris->transport_rencana)
                    + Uang::keSen($baris->penginapan_rencana));

            if ($terpakai + $totalRencana > Uang::keSen($kodeAnggaran->pagu_anggaran)) {
                throw ValidationException::withMessages([
                    'rows' => 'Total rencana melebihi sisa pagu kode anggaran '.$kodeAnggaran->kode_pok.'.',
                ]);
            }
        }

        foreach ($prepared as $row) {
            BarisMatriks::create($row);
        }
    }
}
