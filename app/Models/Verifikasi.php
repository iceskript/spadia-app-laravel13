<?php

namespace App\Models;

use App\Enums\StatusVerifikasi;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['perjalanan_id', 'verifikator_id', 'status', 'catatan', 'verified_at'])]
class Verifikasi extends Model
{
    use HasFactory;

    protected $table = 'verifikasi';

    protected function casts(): array
    {
        return [
            'status' => StatusVerifikasi::class,
            'verified_at' => 'datetime',
        ];
    }

    public function perjalanan()
    {
        return $this->belongsTo(PerjalananDinas::class, 'perjalanan_id');
    }

    public function perjalananDinas()
    {
        return $this->perjalanan();
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'verifikator_id');
    }
}