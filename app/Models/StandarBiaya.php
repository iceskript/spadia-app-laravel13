<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StandarBiaya extends Model
{
    use HasFactory;

    protected $table = 'standar_biaya';

    protected $fillable = ['nama_kab_kota', 'provinsi', 'uang_harian', 'penginapan'];

    public function barisMatriks()
    {
        return $this->hasMany(BarisMatriks::class, 'standar_biaya_id');
    }

    protected function casts(): array
    {
        return [
            'uang_harian' => 'decimal:2',
            'penginapan' => 'decimal:2',
        ];
    }
}
