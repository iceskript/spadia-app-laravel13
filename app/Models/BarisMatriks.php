<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarisMatriks extends Model
{
    use HasFactory;

    protected $table = 'baris_matriks';

    protected $fillable = [
        'perjalanan_id', 'kode_anggaran_id', 'standar_biaya_id', 'kegiatan', 'tujuan', 'jumlah_oh',
        'uh_rencana', 'representatif_rencana', 'transport_rencana', 'penginapan_rencana',
        'uh_realisasi', 'transport_realisasi', 'penginapan_realisasi', 'catatan_realisasi',
    ];

    protected function casts(): array
    {
        return [
            'uh_rencana' => 'decimal:2',
            'representatif_rencana' => 'decimal:2',
            'transport_rencana' => 'decimal:2',
            'penginapan_rencana' => 'decimal:2',
            'uh_realisasi' => 'decimal:2',
            'transport_realisasi' => 'decimal:2',
            'penginapan_realisasi' => 'decimal:2',
        ];
    }

    public function perjalanan()
    {
        return $this->belongsTo(PerjalananDinas::class, 'perjalanan_id');
    }

    public function kodeAnggaran()
    {
        return $this->belongsTo(KodeAnggaran::class, 'kode_anggaran_id');
    }

    public function standarBiaya()
    {
        return $this->belongsTo(StandarBiaya::class, 'standar_biaya_id');
    }
}