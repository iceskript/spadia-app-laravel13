<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::create([
            'nama'     => 'Admin Test',
            'email'    => 'admintest@example.com',
            'nip'      => '199001010001',
            'jabatan'  => 'Kepala',
            'role'     => UserRole::ADMIN,
            'password' => bcrypt('password'),
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard.admin'));

        $response->assertOk();
    }

    public function test_user_can_access_user_dashboard(): void
    {
        $user = User::create([
            'nama'     => 'User Test',
            'email'    => 'usertest@example.com',
            'nip'      => '199001010002',
            'jabatan'  => 'Pegawai',
            'role'     => UserRole::USER,
            'password' => bcrypt('password'),
        ]);

        $response = $this->actingAs($user)->get(route('dashboard.user'));

        $response->assertOk();
    }

    public function test_keuangan_can_access_keuangan_dashboard(): void
    {
        $keuangan = User::create([
            'nama'     => 'Keuangan Test',
            'email'    => 'keuangantest@example.com',
            'nip'      => '199001010003',
            'jabatan'  => 'Kepala Bagian',
            'role'     => UserRole::KEUANGAN,
            'password' => bcrypt('password'),
        ]);

        $response = $this->actingAs($keuangan)->get(route('dashboard.keuangan'));

        $response->assertOk();
    }

    public function test_user_cannot_access_admin_dashboard(): void
    {
        $user = User::create([
            'nama'     => 'User Test',
            'email'    => 'usertest2@example.com',
            'nip'      => '199001010004',
            'jabatan'  => 'Pegawai',
            'role'     => UserRole::USER,
            'password' => bcrypt('password'),
        ]);

        $response = $this->actingAs($user)->get(route('dashboard.admin'));

        $response->assertStatus(403);
    }

    public function test_keuangan_cannot_access_admin_dashboard(): void
    {
        $keuangan = User::create([
            'nama'     => 'Keuangan Test',
            'email'    => 'keuangantest2@example.com',
            'nip'      => '199001010005',
            'jabatan'  => 'Kepala Bagian',
            'role'     => UserRole::KEUANGAN,
            'password' => bcrypt('password'),
        ]);

        $response = $this->actingAs($keuangan)->get(route('dashboard.admin'));

        $response->assertStatus(403);
    }

    public function test_inactive_account_cannot_login(): void
    {
        $user = User::create([
            'nama'     => 'Inactive User',
            'email'    => 'inactive@example.com',
            'nip'      => '199001010006',
            'jabatan'  => 'Pegawai',
            'role'     => UserRole::USER,
            'password' => bcrypt('password'),
            'is_active' => false,
        ]);

        $response = $this->from('/login')->post('/login', [
            'email'    => 'inactive@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_active_account_can_login(): void
    {
        $user = User::create([
            'nama'     => 'Active User',
            'email'    => 'active@example.com',
            'nip'      => '199001010007',
            'jabatan'  => 'Pegawai',
            'role'     => UserRole::USER,
            'password' => bcrypt('password'),
            'is_active' => true,
        ]);

        $response = $this->post('/login', [
            'email'    => 'active@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard.user'));
        $this->assertAuthenticatedAs($user);
    }
}