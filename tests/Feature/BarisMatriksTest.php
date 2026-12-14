<?php

namespace Tests\Feature;

use App\Models\BarisMatriks;
use App\Models\KodeAnggaran;
use App\Models\PerjalananDinas;
use App\Models\StandarBiaya;
use App\Models\User;
use App\Enums\StatusPerjalanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BarisMatriksTest extends TestCase
{
    use RefreshDatabase;

    public function test_baris_matriks_belongs_to_standar_biaya(): void
    {
        $standarBiaya = StandarBiaya::create([
            'nama_kab_kota' => 'Samarinda',
            'provinsi' => 'Kalimantan Timur',
            'uang_harian' => 450000.00,
            'penginapan' => 300000.00,
        ]);

        $pelaksana = User::factory()->create();

        $perjalanan = PerjalananDinas::create([
            'no_st' => 'ST-001',
            'perihal' => 'Perjalanan Dinas',
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => '2026-01-05',
            'status' => StatusPerjalanan::DRAFT,
            'pelaksana_id' => $pelaksana->id,
        ]);

        $kodeAnggaran = KodeAnggaran::create([
            'kode_pok' => '1.10.1',
            'uraian' => 'Biaya Perjalanan Dinas',
            'pagu_anggaran' => 5000000.00,
        ]);

        $barisMatriks = BarisMatriks::create([
            'perjalanan_id' => $perjalanan->id,
            'kode_anggaran_id' => $kodeAnggaran->id,
            'standar_biaya_id' => $standarBiaya->id,
            'kegiatan' => 'Survey',
            'tujuan' => 'Pengumpulan data',
            'jumlah_oh' => 2,
            'uh_rencana' => 450000.00,
            'representatif_rencana' => 1.00,
            'transport_rencana' => 200000.00,
            'penginapan_rencana' => 300000.00,
        ]);

        $this->assertInstanceOf(StandarBiaya::class, $barisMatriks->standarBiaya);
        $this->assertSame($standarBiaya->id, $barisMatriks->standarBiaya->id);
    }

    public function test_standar_biaya_has_many_baris_matriks(): void
    {
        $standarBiaya = StandarBiaya::create([
            'nama_kab_kota' => 'Balikpapan',
            'provinsi' => 'Kalimantan Timur',
            'uang_harian' => 500000.00,
            'penginapan' => 350000.00,
        ]);

        $pelaksana = User::factory()->create();

        $perjalanan = PerjalananDinas::create([
            'no_st' => 'ST-002',
            'perihal' => 'Perjalanan Dinas',
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => '2026-01-05',
            'status' => StatusPerjalanan::DRAFT,
            'pelaksana_id' => $pelaksana->id,
        ]);

        $kodeAnggaran = KodeAnggaran::create([
            'kode_pok' => '1.10.1',
            'uraian' => 'Biaya Perjalanan Dinas',
            'pagu_anggaran' => 5000000.00,
        ]);

        BarisMatriks::create([
            'perjalanan_id' => $perjalanan->id,
            'kode_anggaran_id' => $kodeAnggaran->id,
            'standar_biaya_id' => $standarBiaya->id,
            'kegiatan' => 'Survey',
            'tujuan' => 'Pengumpulan data',
            'jumlah_oh' => 2,
            'uh_rencana' => 500000.00,
            'representatif_rencana' => 1.00,
            'transport_rencana' => 200000.00,
            'penginapan_rencana' => 350000.00,
        ]);

        BarisMatriks::create([
            'perjalanan_id' => $perjalanan->id,
            'kode_anggaran_id' => $kodeAnggaran->id,
            'standar_biaya_id' => $standarBiaya->id,
            'kegiatan' => 'Rapat',
            'tujuan' => 'Koordinasi',
            'jumlah_oh' => 3,
            'uh_rencana' => 500000.00,
            'representatif_rencana' => 1.00,
            'transport_rencana' => 200000.00,
            'penginapan_rencana' => 350000.00,
        ]);

        $this->assertCount(2, $standarBiaya->barisMatriks);
    }

    public function test_standar_biaya_id_boleh_null(): void
    {
        $pelaksana = User::factory()->create();

        $perjalanan = PerjalananDinas::create([
            'no_st' => 'ST-003',
            'perihal' => 'Perjalanan Dinas',
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => '2026-01-05',
            'status' => StatusPerjalanan::DRAFT,
            'pelaksana_id' => $pelaksana->id,
        ]);

        $kodeAnggaran = KodeAnggaran::create([
            'kode_pok' => '1.10.1',
            'uraian' => 'Biaya Perjalanan Dinas',
            'pagu_anggaran' => 5000000.00,
        ]);

        $barisMatriks = BarisMatriks::create([
            'perjalanan_id' => $perjalanan->id,
            'kode_anggaran_id' => $kodeAnggaran->id,
            'standar_biaya_id' => null,
            'kegiatan' => 'Survey',
            'tujuan' => 'Pengumpulan data',
            'jumlah_oh' => 2,
            'uh_rencana' => 450000.00,
            'representatif_rencana' => 1.00,
            'transport_rencana' => 200000.00,
            'penginapan_rencana' => 300000.00,
        ]);

        $this->assertNull($barisMatriks->standar_biaya_id);
        $this->assertNull($barisMatriks->standarBiaya);
    }
}