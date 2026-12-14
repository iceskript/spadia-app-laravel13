<?php

namespace Database\Seeders;

use App\Models\StandarBiaya;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StandarBiayaSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            // Kabupaten/Kota di Kalimantan Timur
            [
                'nama_kab_kota' => 'Samarinda',
                'provinsi' => 'Kalimantan Timur',
                'uang_harian' => 450000,
                'penginapan' => 500000,
            ],
            [
                'nama_kab_kota' => 'Balikpapan',
                'provinsi' => 'Kalimantan Timur',
                'uang_harian' => 500000,
                'penginapan' => 600000,
            ],
            [
                'nama_kab_kota' => 'Bontang',
                'provinsi' => 'Kalimantan Timur',
                'uang_harian' => 450000,
                'penginapan' => 500000,
            ],
            [
                'nama_kab_kota' => 'Kutai Kartanegara',
                'provinsi' => 'Kalimantan Timur',
                'uang_harian' => 400000,
                'penginapan' => 450000,
            ],
            [
                'nama_kab_kota' => 'Penajam Paser Utara',
                'provinsi' => 'Kalimantan Timur',
                'uang_harian' => 400000,
                'penginapan' => 450000,
            ],
            [
                'nama_kab_kota' => 'Kutai Barat',
                'provinsi' => 'Kalimantan Timur',
                'uang_harian' => 400000,
                'penginapan' => 400000,
            ],
            [
                'nama_kab_kota' => 'Kutai Timur',
                'provinsi' => 'Kalimantan Timur',
                'uang_harian' => 400000,
                'penginapan' => 400000,
            ],
            [
                'nama_kab_kota' => 'Berau',
                'provinsi' => 'Kalimantan Timur',
                'uang_harian' => 400000,
                'penginapan' => 400000,
            ],
            [
                'nama_kab_kota' => 'Pasir',
                'provinsi' => 'Kalimantan Timur',
                'uang_harian' => 400000,
                'penginapan' => 400000,
            ],
            [
                'nama_kab_kota' => 'Mahakam Ulu',
                'provinsi' => 'Kalimantan Timur',
                'uang_harian' => 400000,
                'penginapan' => 400000,
            ],
            [
                'nama_kab_kota' => 'West Kutai',
                'provinsi' => 'Kalimantan Timur',
                'uang_harian' => 400000,
                'penginapan' => 400000,
            ],
        ];

        foreach ($data as $item) {
            StandarBiaya::create($item);
        }
    }
}