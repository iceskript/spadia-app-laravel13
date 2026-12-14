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
        if (! app()->environment('local')) {
            return;
        }

        $this->createOrUpdateUser([
            'nama'     => 'Administrator',
            'email'    => 'admin@spadia.bps.go.id',
            'nip'      => '198001010001',
            'jabatan'  => 'Kepala BPS',
            'role'     => UserRole::ADMIN,
            'password' => bcrypt('password'),
        ]);

        $this->createOrUpdateUser([
            'nama'     => 'Pelaksana Perjalanan Dinas',
            'email'    => 'user@spadia.bps.go.id',
            'nip'      => '198501010002',
            'jabatan'  => 'Pegawai',
            'role'     => UserRole::USER,
            'password' => bcrypt('password'),
        ]);

        $this->createOrUpdateUser([
            'nama'     => 'Officer Keuangan',
            'email'    => 'keuangan@spadia.bps.go.id',
            'nip'      => '198201010003',
            'jabatan'  => 'Kepala Bagian Keuangan',
            'role'     => UserRole::KEUANGAN,
            'password' => bcrypt('password'),
        ]);

        $this->call(StandarBiayaSeeder::class);
    }

    /**
     * Create or update a user by email (idempotent).
     */
    protected function createOrUpdateUser(array $attributes): void
    {
        $email = $attributes['email'];

        User::updateOrCreate(
            ['email' => $email],
            $attributes
        );
    }
}
