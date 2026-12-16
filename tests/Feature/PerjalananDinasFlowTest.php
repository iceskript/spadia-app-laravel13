<?php

namespace Tests\Feature;

use App\Enums\JenisDokumen;
use App\Enums\StatusPerjalanan;
use App\Enums\StatusVerifikasi;
use App\Enums\UserRole;
use App\Models\Dokumen;
use App\Models\KodeAnggaran;
use App\Models\PerjalananDinas;
use App\Models\StandarBiaya;
use App\Models\User;
use App\Models\Verifikasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class PerjalananDinasFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_creates_a_draft_and_uh_is_calculated_from_standard_cost(): void
    {
        $admin = User::factory()->create(['role' => UserRole::ADMIN]);
        $pelaksana = User::factory()->create();
        $kode = KodeAnggaran::create([
            'kode_pok' => '524111',
            'uraian' => 'Perjalanan dinas',
            'pagu_anggaran' => '2000000.00',
        ]);
        $standar = StandarBiaya::create([
            'nama_kab_kota' => 'Samarinda',
            'provinsi' => 'Kalimantan Timur',
            'uang_harian' => '450000.00',
            'penginapan' => '300000.00',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.perjalanan-dinas.store'), [
            'no_st' => 'ST-2026-001',
            'perihal' => 'Koordinasi data',
            'tanggal_mulai' => '2026-12-20',
            'tanggal_selesai' => '2026-12-21',
            'pelaksana_id' => $pelaksana->id,
            'rows' => [[
                'kode_anggaran_id' => $kode->id,
                'standar_biaya_id' => $standar->id,
                'kegiatan' => 'Koordinasi',
                'tujuan' => 'Samarinda',
                'jumlah_oh' => 2,
                'representatif_rencana' => '0',
                'transport_rencana' => '125000',
                'penginapan_rencana' => '300000',
            ]],
        ]);

        $response->assertRedirect(route('admin.perjalanan-dinas.index'));
        $this->assertDatabaseHas('perjalanan_dinas', [
            'no_st' => 'ST-2026-001',
            'status' => StatusPerjalanan::DRAFT->value,
        ]);
        $this->assertDatabaseHas('baris_matriks', [
            'uh_rencana' => '900000.00',
            'jumlah_oh' => 2,
        ]);
    }

    public function test_admin_can_attach_travel_evidence_without_location_when_creating_a_draft(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['role' => UserRole::ADMIN]);
        $pelaksana = User::factory()->create();
        $kode = KodeAnggaran::create([
            'kode_pok' => '524111',
            'uraian' => 'Perjalanan dinas',
            'pagu_anggaran' => '2000000.00',
        ]);
        $standar = StandarBiaya::create([
            'nama_kab_kota' => 'Samarinda',
            'provinsi' => 'Kalimantan Timur',
            'uang_harian' => '450000.00',
            'penginapan' => '300000.00',
        ]);
        $file = UploadedFile::fake()->create('tiket.pdf', 100, 'application/pdf');

        $this->actingAs($admin)->post(route('admin.perjalanan-dinas.store'), [
            'no_st' => 'ST-WITH-EVIDENCE',
            'perihal' => 'Perjalanan dengan bukti',
            'tanggal_mulai' => '2026-12-20',
            'tanggal_selesai' => '2026-12-21',
            'pelaksana_id' => $pelaksana->id,
            'rows' => [[
                'kode_anggaran_id' => $kode->id,
                'standar_biaya_id' => $standar->id,
                'kegiatan' => 'Koordinasi',
                'tujuan' => 'Samarinda',
                'jumlah_oh' => 1,
            ]],
            'dokumen' => [['jenis' => JenisDokumen::TIKET->value, 'file' => $file]],
        ])->assertRedirect(route('admin.perjalanan-dinas.index'));

        $document = Dokumen::firstOrFail();
        $this->assertSame(JenisDokumen::TIKET, $document->jenis);
        Storage::disk('local')->assertExists($document->file_path);
    }

    public function test_admin_cannot_exceed_budget(): void
    {
        $admin = User::factory()->create(['role' => UserRole::ADMIN]);
        $pelaksana = User::factory()->create();
        $kode = KodeAnggaran::create([
            'kode_pok' => '524111',
            'uraian' => 'Perjalanan dinas',
            'pagu_anggaran' => '500000.00',
        ]);
        $standar = StandarBiaya::create([
            'nama_kab_kota' => 'Balikpapan',
            'provinsi' => 'Kalimantan Timur',
            'uang_harian' => '400000.00',
            'penginapan' => '300000.00',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.perjalanan-dinas.create'))
            ->post(route('admin.perjalanan-dinas.store'), [
                'no_st' => 'ST-OVER-BUDGET',
                'perihal' => 'Kegiatan',
                'tanggal_mulai' => '2026-12-21',
                'tanggal_selesai' => '2026-12-22',
                'pelaksana_id' => $pelaksana->id,
                'rows' => [[
                    'kode_anggaran_id' => $kode->id,
                    'standar_biaya_id' => $standar->id,
                    'kegiatan' => 'Kegiatan',
                    'tujuan' => 'Balikpapan',
                    'jumlah_oh' => 2,
                    'transport_rencana' => 0,
                    'penginapan_rencana' => 0,
                ]],
            ])
            ->assertSessionHasErrors('rows');

        $this->assertDatabaseMissing('perjalanan_dinas', ['no_st' => 'ST-OVER-BUDGET']);
    }

    public function test_date_range_must_end_on_or_after_the_start_date(): void
    {
        $admin = User::factory()->create(['role' => UserRole::ADMIN]);

        $this->actingAs($admin)
            ->from(route('admin.perjalanan-dinas.create'))
            ->post(route('admin.perjalanan-dinas.store'), [
                'no_st' => 'ST-INVALID-DATE',
                'perihal' => 'Kegiatan',
                'tanggal_mulai' => '2026-12-21',
                'tanggal_selesai' => '2026-12-20',
                'pelaksana_id' => User::factory()->create()->id,
                'rows' => [],
            ])
            ->assertSessionHasErrors(['tanggal_selesai', 'rows']);
    }

    public function test_only_the_assigned_user_can_open_their_travel_and_users_cannot_create_reports(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $report = PerjalananDinas::create([
            'no_st' => 'ST-OWNER',
            'perihal' => 'Perjalanan pemilik',
            'tanggal_mulai' => '2026-12-20',
            'tanggal_selesai' => '2026-12-21',
            'status' => StatusPerjalanan::BERJALAN,
            'pelaksana_id' => $owner->id,
        ]);

        $this->actingAs($otherUser)
            ->get(route('perjalanan-detail', $report))
            ->assertForbidden();

        $this->post(route('admin.perjalanan-dinas.store'))
            ->assertForbidden();
    }

    public function test_resubmission_creates_a_new_pending_verification_record(): void
    {
        $owner = User::factory()->create();
        $finance = User::factory()->create(['role' => UserRole::KEUANGAN]);
        $report = PerjalananDinas::create([
            'no_st' => 'ST-REVISION',
            'perihal' => 'Perjalanan revisi',
            'tanggal_mulai' => '2026-12-20',
            'tanggal_selesai' => '2026-12-21',
            'status' => StatusPerjalanan::BERJALAN,
            'pelaksana_id' => $owner->id,
        ]);
        Dokumen::create([
            'perjalanan_id' => $report->id,
            'jenis' => JenisDokumen::FOTO,
            'file_path' => 'bukti/foto.jpg',
        ]);
        Verifikasi::create([
            'perjalanan_id' => $report->id,
            'verifikator_id' => $finance->id,
            'status' => StatusVerifikasi::REVISI,
            'catatan' => 'Lengkapi bukti.',
            'verified_at' => now(),
        ]);

        $this->actingAs($owner)
            ->post(route('perjalanan-dinas.submit-verifikasi', $report))
            ->assertRedirect();

        $this->assertDatabaseCount('verifikasi', 2);
        $this->assertDatabaseHas('verifikasi', [
            'perjalanan_id' => $report->id,
            'status' => StatusVerifikasi::PENDING->value,
            'verifikator_id' => null,
        ]);
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $finance->id,
            'notifiable_type' => User::class,
        ]);
    }

    public function test_only_finance_can_approve_and_approval_records_verifier_and_timestamp(): void
    {
        $owner = User::factory()->create();
        $finance = User::factory()->create(['role' => UserRole::KEUANGAN]);
        $report = PerjalananDinas::create([
            'no_st' => 'ST-APPROVAL',
            'perihal' => 'Perjalanan disetujui',
            'tanggal_mulai' => '2026-12-20',
            'tanggal_selesai' => '2026-12-21',
            'status' => StatusPerjalanan::BERJALAN,
            'pelaksana_id' => $owner->id,
        ]);
        $pending = Verifikasi::create([
            'perjalanan_id' => $report->id,
            'verifikator_id' => null,
            'status' => StatusVerifikasi::PENDING,
        ]);

        $this->actingAs($owner)
            ->post(route('verifikasi.aksi', [$report, 'setujui']), ['catatan' => 'Sudah lengkap'])
            ->assertForbidden();

        $this->actingAs($finance)
            ->from(route('verifikasi.index'))
            ->post(route('verifikasi.aksi', [$report, 'setujui']))
            ->assertSessionHasErrors('catatan');

        $this->actingAs($finance)
            ->post(route('verifikasi.aksi', [$report, 'setujui']), ['catatan' => 'Sudah lengkap'])
            ->assertRedirect();

        $this->assertDatabaseHas('verifikasi', [
            'id' => $pending->id,
            'status' => StatusVerifikasi::DISETUJUI->value,
            'verifikator_id' => $finance->id,
            'catatan' => 'Sudah lengkap',
        ]);
        $this->assertNotNull($pending->fresh()->verified_at);
        $this->assertSame(StatusPerjalanan::SELESAI, $report->fresh()->status);
    }

    public function test_proof_upload_does_not_require_location_and_is_stored_on_the_private_disk(): void
    {
        Storage::fake('local');
        $owner = User::factory()->create();
        $report = PerjalananDinas::create([
            'no_st' => 'ST-WITHOUT-LOCATION',
            'perihal' => 'Bukti tanpa lokasi',
            'tanggal_mulai' => '2026-12-20',
            'tanggal_selesai' => '2026-12-21',
            'status' => StatusPerjalanan::BERJALAN,
            'pelaksana_id' => $owner->id,
        ]);
        $kode = KodeAnggaran::create([
            'kode_pok' => '524112',
            'uraian' => 'Transportasi',
            'pagu_anggaran' => '1000000.00',
        ]);
        $standar = StandarBiaya::create([
            'nama_kab_kota' => 'Samarinda',
            'provinsi' => 'Kalimantan Timur',
            'uang_harian' => '100000.00',
            'penginapan' => '200000.00',
        ]);
        $baris = $report->barisMatriks()->create([
            'kode_anggaran_id' => $kode->id,
            'standar_biaya_id' => $standar->id,
            'kegiatan' => 'Survei',
            'tujuan' => 'Samarinda',
            'jumlah_oh' => 1,
            'uh_rencana' => '100000.00',
            'representatif_rencana' => '0.00',
            'transport_rencana' => '0.00',
            'penginapan_rencana' => '0.00',
        ]);
        $payload = [
            'rows' => [$baris->id => [
                'uh_realisasi' => '100000',
                'transport_realisasi' => '50000',
                'penginapan_realisasi' => '0',
                'catatan_realisasi' => 'Perjalanan selesai',
            ]],
            'dokumen' => [[
                'jenis' => JenisDokumen::FOTO->value,
                'file' => UploadedFile::fake()->create('foto.jpg', 100, 'image/jpeg'),
            ]],
        ];

        $this->actingAs($owner)
            ->post(route('perjalanan-dinas.update-realisasi', $report), $payload)
            ->assertRedirect();
        $dokumen = Dokumen::firstOrFail();
        Storage::disk('local')->assertExists($dokumen->file_path);
        $this->get(route('dokumen.download', $dokumen))->assertOk();

        $other = User::factory()->create();
        $this->actingAs($other)->get(route('dokumen.download', $dokumen))->assertForbidden();
    }

    public function test_admin_cannot_change_their_own_role(): void
    {
        $admin = User::factory()->create(['role' => UserRole::ADMIN]);

        $this->actingAs($admin)
            ->from(route('admin.akun.edit', $admin))
            ->put(route('admin.akun.update', $admin), [
                'nama' => $admin->nama,
                'nip' => $admin->nip,
                'jabatan' => $admin->jabatan,
                'email' => $admin->email,
                'role' => UserRole::USER->value,
                'password' => '',
            ])
            ->assertSessionHasErrors('role');

        $this->assertSame(UserRole::ADMIN, $admin->fresh()->role);
    }

    public function test_admin_can_manage_references_and_cannot_delete_references_in_use(): void
    {
        $admin = User::factory()->create(['role' => UserRole::ADMIN]);
        $pelaksana = User::factory()->create();
        $this->actingAs($admin);

        $this->post(route('admin.kode-anggaran.store'), [
            'kode_pok' => '524113',
            'uraian' => 'Biaya penginapan',
            'pagu_anggaran' => '1000000.00',
        ])->assertRedirect(route('admin.referensi-data.index', ['jenis' => 'kode-anggaran']));
        $kode = KodeAnggaran::firstOrFail();

        $this->post(route('admin.standar-biaya.store'), [
            'nama_kab_kota' => 'Bontang',
            'provinsi' => 'Kalimantan Timur',
            'uang_harian' => '400000.00',
            'penginapan' => '300000.00',
        ])->assertRedirect(route('admin.referensi-data.index', ['jenis' => 'standar-biaya']));
        $standar = StandarBiaya::firstOrFail();

        $report = PerjalananDinas::create([
            'no_st' => 'ST-REFERENCE',
            'perihal' => 'Menggunakan referensi',
            'tanggal_mulai' => '2026-12-20',
            'tanggal_selesai' => '2026-12-21',
            'status' => StatusPerjalanan::DRAFT,
            'pelaksana_id' => $pelaksana->id,
        ]);
        $report->barisMatriks()->create([
            'kode_anggaran_id' => $kode->id,
            'standar_biaya_id' => $standar->id,
            'kegiatan' => 'Kegiatan',
            'tujuan' => 'Bontang',
            'jumlah_oh' => 1,
            'uh_rencana' => '400000.00',
            'representatif_rencana' => '0.00',
            'transport_rencana' => '0.00',
            'penginapan_rencana' => '0.00',
        ]);

        $this->delete(route('admin.kode-anggaran.destroy', $kode))->assertRedirect();
        $this->delete(route('admin.standar-biaya.destroy', $standar))->assertRedirect();
        $this->assertDatabaseHas('kode_anggaran', ['id' => $kode->id]);
        $this->assertDatabaseHas('standar_biaya', ['id' => $standar->id]);

        $this->post(route('admin.akun.store'), [
            'nama' => 'Pegawai Baru',
            'nip' => '123456789012345',
            'jabatan' => 'Staf',
            'email' => 'pegawai-baru@example.test',
            'role' => UserRole::USER->value,
            'password' => 'password123',
        ])->assertRedirect(route('admin.referensi-data.index', ['jenis' => 'akun']));

        $this->assertTrue(Hash::check('password123', User::where('email', 'pegawai-baru@example.test')->value('password')));
    }

    public function test_approved_report_can_be_downloaded_as_a_pdf(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['role' => UserRole::ADMIN]);
        $owner = User::factory()->create();
        $finance = User::factory()->create(['role' => UserRole::KEUANGAN]);
        $report = PerjalananDinas::create([
            'no_st' => 'ST-PDF',
            'perihal' => 'Laporan PDF',
            'tanggal_mulai' => '2026-12-20',
            'tanggal_selesai' => '2026-12-21',
            'status' => StatusPerjalanan::SELESAI,
            'pelaksana_id' => $owner->id,
        ]);
        Verifikasi::create([
            'perjalanan_id' => $report->id,
            'verifikator_id' => $finance->id,
            'status' => StatusVerifikasi::DISETUJUI,
            'catatan' => 'Disetujui.',
            'verified_at' => now(),
        ]);
        $this->actingAs($admin)
            ->get(route('perjalanan-dinas.pdf', $report))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_admin_user_and_finance_pages_render_for_their_roles(): void
    {
        $admin = User::factory()->create(['role' => UserRole::ADMIN]);
        $this->actingAs($admin);
        $this->get(route('admin.perjalanan-dinas.index'))->assertOk();
        $this->get(route('admin.perjalanan-dinas.create'))
            ->assertRedirect(route('admin.perjalanan-dinas.index', ['buat' => 1]));
        $this->get(route('admin.perjalanan-dinas.index', ['buat' => 1]))
            ->assertOk()
            ->assertSee('data-autoshow-dialog open', false)
            ->assertSee(route('admin.perjalanan-dinas.store'), false);
        $this->get(route('admin.kode-anggaran.index'))
            ->assertRedirect(route('admin.referensi-data.index', ['jenis' => 'kode-anggaran']));
        $this->get(route('admin.standar-biaya.index'))
            ->assertRedirect(route('admin.referensi-data.index', ['jenis' => 'standar-biaya']));
        $this->get(route('admin.akun.index'))
            ->assertRedirect(route('admin.referensi-data.index', ['jenis' => 'akun']));
        $this->get(route('admin.referensi-data.index'))->assertOk();

        $owner = User::factory()->create();
        $report = PerjalananDinas::create([
            'no_st' => 'ST-UI',
            'perihal' => 'Render halaman detail',
            'tanggal_mulai' => '2026-12-20',
            'tanggal_selesai' => '2026-12-21',
            'status' => StatusPerjalanan::BERJALAN,
            'pelaksana_id' => $owner->id,
        ]);
        $this->actingAs($admin)->get(route('admin.perjalanan-dinas.show', $report))->assertOk();
        $this->actingAs($owner);
        $this->get(route('perjalanan-saya'))->assertOk();
        $this->get(route('perjalanan-detail', $report))->assertOk();

        $finance = User::factory()->create(['role' => UserRole::KEUANGAN]);
        $this->actingAs($finance)->get(route('verifikasi.index'))->assertOk();
    }
}
