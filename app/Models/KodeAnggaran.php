<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KodeAnggaran extends Model
{
    use HasFactory;

    protected $table = 'kode_anggaran';

    protected $fillable = ['kode_pok', 'uraian', 'pagu_anggaran'];

    protected function casts(): array
    {
        return [
            'pagu_anggaran' => 'decimal:2',
        ];
    }

    public function barisMatriks()
    {
        return $this->hasMany(BarisMatriks::class, 'kode_anggaran_id');
    }
}