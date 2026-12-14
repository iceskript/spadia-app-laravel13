<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ADMIN
        User::factory()->create([
            'nama' => 'Administrator',
            'email' => 'admin@spadia.bps.go.id',
            'nip' => '198001010001',
            'jabatan' => 'Kepala BPS',
            'role' => UserRole::ADMIN,
        ]);

        // USER (pelaksana)
        User::factory()->create([
            'nama' => 'Pelaksana Perjalanan Dinas',
            'email' => 'user@spadia.bps.go.id',
            'nip' => '198501010002',
            'jabatan' => 'Pegawai',
            'role' => UserRole::USER,
        ]);

        // KEUANGAN
        User::factory()->create([
            'nama' => 'Officer Keuangan',
            'email' => 'keuangan@spadia.bps.go.id',
            'nip' => '198201010003',
            'jabatan' => 'Kepala Bagian Keuangan',
            'role' => UserRole::KEUANGAN,
        ]);

        $this->call(StandarBiayaSeeder::class);
    }
}
