<?php

namespace App\Models;

use App\Enums\StatusPerjalanan;
use App\Support\Uang;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['no_st', 'perihal', 'tanggal_mulai', 'tanggal_selesai', 'status', 'pelaksana_id'])]
class PerjalananDinas extends Model
{
    use HasFactory;

    protected $table = 'perjalanan_dinas';

    protected $fillable = ['no_st', 'perihal', 'tanggal_mulai', 'tanggal_selesai', 'status', 'pelaksana_id'];

    protected function casts(): array
    {
        return [
            'status' => StatusPerjalanan::class,
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
        ];
    }

    public function pelaksana()
    {
        return $this->belongsTo(User::class, 'pelaksana_id');
    }

    public function barisMatriks()
    {
        return $this->hasMany(BarisMatriks::class, 'perjalanan_id');
    }

    public function dokumen()
    {
        return $this->hasMany(Dokumen::class, 'perjalanan_id');
    }

    public function verifikasi()
    {
        return $this->hasMany(Verifikasi::class, 'perjalanan_id');
    }

    public function verifikasiTerbaru()
    {
        return $this->hasOne(Verifikasi::class, 'perjalanan_id')->latestOfMany();
    }

    public function getTotalRencanaAttribute(): int
    {
        $sen = $this->barisMatriks->sum(
            fn (BarisMatriks $baris) => Uang::keSen($baris->uh_rencana)
                + Uang::keSen($baris->representatif_rencana)
                + Uang::keSen($baris->transport_rencana)
                + Uang::keSen($baris->penginapan_rencana)
        );

        return (int) $sen;
    }

    public function getTotalRealisasiAttribute(): int
    {
        $sen = $this->barisMatriks->sum(
            fn (BarisMatriks $baris) => Uang::keSen($baris->uh_realisasi)
                + Uang::keSen($baris->transport_realisasi)
                + Uang::keSen($baris->penginapan_realisasi)
        );

        return (int) $sen;
    }
}