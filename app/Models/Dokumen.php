<?php

namespace App\Models;

use App\Enums\JenisDokumen;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    use HasFactory;

    protected $table = 'dokumen';

    protected $fillable = ['perjalanan_id', 'jenis', 'file_path'];

    protected function casts(): array
    {
        return [
            'jenis' => JenisDokumen::class,
        ];
    }

    public function perjalanan()
    {
        return $this->belongsTo(PerjalananDinas::class, 'perjalanan_id');
    }
}
