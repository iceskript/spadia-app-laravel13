<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StandarBiaya extends Model
{
    use HasFactory;

    protected $fillable = ['nama_kab_kota', 'provinsi', 'uang_harian', 'penginapan'];

    protected function casts(): array
    {
        return [
            'uang_harian' => 'decimal:2',
            'penginapan' => 'decimal:2',
        ];
    }
}