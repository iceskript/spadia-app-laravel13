<?php

namespace App\Http\Controllers;

use App\Enums\StatusVerifikasi;
use App\Models\BarisMatriks;
use App\Models\KodeAnggaran;
use App\Models\PerjalananDinas;
use App\Models\Verifikasi;
use App\Support\Uang;
use Illuminate\Database\Eloquent\Builder;

class DashboardController extends Controller
{
    public function admin()
    {
        return view('dashboard.admin', $this->data());
    }

    public function user()
    {
        return view('dashboard.user', $this->data(
            auth()->user()->perjalananDinas()->getQuery(),
        ));
    }

    public function keuangan()
    {
        return view('dashboard.keuangan', $this->data());
    }

    private function data(?Builder $scope = null): array
    {
        $pagu = Uang::keSen(KodeAnggaran::sum('pagu_anggaran'));
        $baris = BarisMatriks::query()
            ->get(['uh_rencana', 'representatif_rencana', 'transport_rencana', 'penginapan_rencana']);
        $terpakai = $baris->sum(fn (BarisMatriks $row) => Uang::keSen($row->uh_rencana)
            + Uang::keSen($row->representatif_rencana)
            + Uang::keSen($row->transport_rencana)
            + Uang::keSen($row->penginapan_rencana));

        $laporanTerbaru = PerjalananDinas::with('pelaksana')
            ->when($scope, fn (Builder $query) => $query->whereIn(
                'id',
                (clone $scope)->select('id'),
            ))
            ->latest()
            ->limit(5)
            ->get();

        return [
            'pagu' => $pagu,
            'terpakai' => (int) $terpakai,
            'sisa' => max(0, $pagu - (int) $terpakai),
            'menungguVerifikasi' => Verifikasi::where('status', StatusVerifikasi::PENDING->value)
                ->when($scope, fn (Builder $query) => $query->whereIn(
                    'perjalanan_id',
                    (clone $scope)->select('id'),
                ))
                ->count(),
            'laporanTerbaru' => $laporanTerbaru,
        ];
    }
}
