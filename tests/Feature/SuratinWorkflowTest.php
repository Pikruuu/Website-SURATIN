<?php

namespace Tests\Feature;

use App\Models\ArsipSurat;
use App\Models\JenisSurat;
use App\Models\PengajuanSurat;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SuratinWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_pages_render_and_auth_guards_work(): void
    {
        $this->get('/')->assertOk()->assertSee('SURATIN');
        $this->get('/register')->assertOk()->assertSee('Buat akun warga');

        $this->get('/warga/dashboard')->assertRedirect('/');
        $this->get('/petugas/dashboard')->assertRedirect('/');
        $this->get('/kades/approval')->assertRedirect('/');
        $this->get('/admin/dashboard')->assertRedirect('/');
    }

    public function test_login_and_register_warga(): void
    {
        $this->post('/login', [
            'nik' => '3201010101010001',
            'password' => 'demo12345',
        ])->assertRedirect(route('warga.dashboard'));

        $this->post('/logout')->assertRedirect('/');

        $this->post('/register', [
            'name' => 'Tono Warga Baru',
            'nik' => '3201019999990001',
            'phone' => '081234567899',
            'email' => 'tono.baru@mail.com',
            'address' => 'Jl. Baru No. 99, RT 01/RW 02',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'agree_terms' => '1',
        ])->assertRedirect(route('warga.dashboard'));

        $this->assertDatabaseHas('users', [
            'nik' => '3201019999990001',
            'role' => 'warga',
        ]);
    }

    public function test_demo_login_and_role_access_control(): void
    {
        $demoRedirects = [
            '3201010101010001' => route('warga.dashboard'),
            '3201010101010002' => route('petugas.dashboard'),
            '3201010101010003' => route('kades.approval'),
            '3201010101010004' => route('admin.dashboard'),
        ];

        foreach ($demoRedirects as $nik => $expectedRedirect) {
            $this->post(route('login.demo'), ['nik' => (string) $nik])
                ->assertRedirect($expectedRedirect);
            $this->post(route('logout'))->assertRedirect('/');
        }

        $this->post(route('login.demo'), ['nik' => '3201010101019999'])
            ->assertForbidden();

        $warga = User::where('nik', '3201010101010001')->firstOrFail();
        $kades = User::where('nik', '3201010101010003')->firstOrFail();
        $admin = User::where('nik', '3201010101010004')->firstOrFail();

        $this->actingAs($warga)->get(route('warga.dashboard'))->assertOk()->assertSee('id="srSidebar"', false)->assertSee('unified-sidebar.css', false);
        $this->actingAs($warga)->get(route('warga.ajukan'))
            ->assertOk()
            ->assertSee('id="srSidebar"', false)
            ->assertSee('unified-sidebar.css', false)
            ->assertSee('Pembuatan KTP')
            ->assertSee('Pembaruan KTP')
            ->assertSee('Pembuatan KK')
            ->assertSee('Pembaruan KK')
            ->assertSee('Pembuatan Akta')
            ->assertDontSee('Surat Keterangan Domisili')
            ->assertDontSee('Surat Keterangan Usaha')
            ->assertDontSee('Surat Keterangan Pindah')
            ->assertDontSee('Surat Keterangan Tidak Mampu');
        $this->actingAs($warga)->get(route('warga.lacak'))->assertOk()->assertSee('id="srSidebar"', false)->assertSee('unified-sidebar.css', false);
        $this->actingAs($warga)->get(route('profil.index'))->assertOk()->assertSee('id="srSidebar"', false)->assertSee('unified-sidebar.css', false);
        $this->actingAs($warga)->get(route('admin.dashboard'))->assertRedirect(route('warga.dashboard'));
        $this->actingAs($warga)->get(route('petugas.dashboard'))->assertRedirect(route('warga.dashboard'));

        // Kepala Desa can view dashboard petugas, approval, arsip, laporan, and admin overview
        $this->actingAs($kades)->get(route('kades.approval'))->assertOk()->assertSee('id="srSidebar"', false);
        $this->actingAs($kades)->get(route('petugas.dashboard'))->assertOk()->assertSee('id="srSidebar"', false);
        $this->actingAs($kades)->get(route('arsip.index'))->assertOk()->assertSee('id="srSidebar"', false);
        $this->actingAs($kades)->get(route('admin.dashboard'))->assertOk()->assertSee('id="srSidebar"', false);
        $this->actingAs($kades)->get(route('admin.laporan'))->assertOk()->assertSee('id="srSidebar"', false);

        // Admin can access all pages
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('id="srSidebar"', false);
        $this->actingAs($admin)->get(route('admin.pengguna'))->assertOk()->assertSee('id="srSidebar"', false);
        $this->actingAs($admin)->get(route('admin.laporan'))->assertOk()->assertSee('id="srSidebar"', false);
        $this->actingAs($admin)->get(route('arsip.index'))->assertOk()->assertSee('id="srSidebar"', false);
        $this->actingAs($admin)->get(route('petugas.dashboard'))->assertOk()->assertSee('id="srSidebar"', false);
        $this->actingAs($admin)->get(route('kades.approval'))->assertOk()->assertSee('id="srSidebar"', false);
        $this->actingAs($admin)->get(route('warga.dashboard'))->assertOk()->assertSee('id="srSidebar"', false);
    }

    public function test_full_letter_lifecycle_from_submission_to_archive(): void
    {
        $warga = User::where('nik', '3201010101010001')->firstOrFail();
        $petugas = User::where('nik', '3201010101010002')->firstOrFail();
        $kades = User::where('nik', '3201010101010003')->firstOrFail();
        $jenis = JenisSurat::firstOrFail();

        // 1. Warga submits letter with PDF attachment
        $file = UploadedFile::fake()->create('ktp-pemohon.pdf', 120, 'application/pdf');
        $response = $this->actingAs($warga)->post(route('warga.ajukan.store'), [
            'jenis_surat_id' => $jenis->id,
            'nama_pemohon' => $warga->name,
            'nik_pemohon' => $warga->nik,
            'alamat_pemohon' => $warga->address,
            'telepon_pemohon' => $warga->phone,
            'email_pemohon' => $warga->email,
            'keperluan' => 'Tes End-to-End',
            'berkas' => $file,
            'pernyataan' => '1',
        ]);
        $response->assertRedirect(route('warga.lacak'));

        $pengajuan = PengajuanSurat::where('keperluan', 'Tes End-to-End')->firstOrFail();
        $this->assertSame(PengajuanSurat::STATUS_MENUNGGU, $pengajuan->status);
        $this->assertCount(1, $pengajuan->lampiran);

        // Warga can read own timeline JSON
        $this->actingAs($warga)->getJson(route('surat.timeline', $pengajuan))
            ->assertOk()
            ->assertJsonPath('kode', $pengajuan->kode)
            ->assertJsonPath('status', 'menunggu');

        // Another warga cannot view it
        $otherWarga = User::where('nik', '3201010101010005')->firstOrFail();
        $this->actingAs($otherWarga)->getJson(route('surat.timeline', $pengajuan))->assertForbidden();

        // 2. Petugas verifies checklist & forwards to Kades
        $this->actingAs($petugas)->get(route('petugas.detail', $pengajuan))->assertOk();
        $this->actingAs($petugas)->post(route('petugas.teruskan', $pengajuan), [
            'checklist' => ['C1', 'C2', 'C3', 'C4'],
            'catatan_petugas' => 'Berkas lengkap dan valid.',
        ])->assertRedirect(route('petugas.antrean'));

        $pengajuan->refresh();
        $this->assertSame(PengajuanSurat::STATUS_DITERUSKAN, $pengajuan->status);

        // 3. Kepala Desa approves & signs with PNG data URL
        $png = 'data:image/png;base64,'.base64_encode(str_repeat('A', 200));
        $this->actingAs($kades)->get(route('kades.tinjau', $pengajuan))->assertOk();
        $this->actingAs($kades)->post(route('kades.setujui', $pengajuan), [
            'catatan_kades' => 'Disetujui.',
            'signature_data' => $png,
        ])->assertRedirect(route('kades.approval'));

        $pengajuan->refresh();
        $this->assertSame(PengajuanSurat::STATUS_DISETUJUI, $pengajuan->status);
        $this->assertNotNull($pengajuan->signature_path);
        Storage::disk('local')->assertExists($pengajuan->signature_path);

        // 4. Petugas sees approved view and publishes letter -> creates archive
        $this->actingAs($petugas)->get(route('petugas.detail', $pengajuan))
            ->assertOk()
            ->assertSee('Terbitkan');

        $this->actingAs($petugas)->post(route('petugas.terbitkan', $pengajuan))
            ->assertRedirect(route('petugas.antrean'));

        $pengajuan->refresh();
        $this->assertSame(PengajuanSurat::STATUS_SELESAI, $pengajuan->status);
        $this->assertNotNull($pengajuan->nomor_surat);

        $arsip = ArsipSurat::where('kode_arsip', $pengajuan->kode)->firstOrFail();
        $this->assertSame($pengajuan->nomor_surat, $arsip->nomor_surat);

        // 5. Warga can print and download completed letter
        $this->actingAs($warga)->get(route('surat.cetak', $pengajuan))->assertOk()->assertSee($pengajuan->nomor_surat);
        $this->actingAs($warga)->get(route('surat.download', $pengajuan))->assertOk();
    }

    public function test_admin_user_crud_and_expired_archive_cleanup_and_csv_export(): void
    {
        $admin = User::where('nik', '3201010101010004')->firstOrFail();

        // Create user
        $createRes = $this->actingAs($admin)->postJson(route('admin.pengguna.store'), [
            'name' => 'Pegawai Baru',
            'nik' => '3201018888880001',
            'email' => 'pegawai.baru@kelurahan.go.id',
            'role' => 'petugas',
            'password' => 'rahasia123',
        ])->assertCreated();

        $newId = $createRes->json('data.id');

        // Update user
        $this->actingAs($admin)->putJson(route('admin.pengguna.update', $newId), [
            'name' => 'Pegawai Baru Updated',
            'nik' => '3201018888880001',
            'email' => 'pegawai.baru@kelurahan.go.id',
            'role' => 'kades',
        ])->assertOk()->assertJsonPath('data.role', 'kades');

        // Reset password
        $this->actingAs($admin)->postJson(route('admin.pengguna.reset', $newId))->assertOk();
        $this->assertTrue(Hash::check('kelurahan123', User::findOrFail($newId)->password));

        // Cannot delete self
        $this->actingAs($admin)->deleteJson(route('admin.pengguna.destroy', $admin->id))->assertUnprocessable();

        // Delete created user
        $this->actingAs($admin)->deleteJson(route('admin.pengguna.destroy', $newId))->assertOk();
        $this->assertDatabaseMissing('users', ['id' => $newId]);

        // Expired archive cleanup (> 10 years)
        $this->assertDatabaseHas('arsip_surat', ['kode_arsip' => 'SRT-2015-0001']);
        $this->actingAs($admin)->deleteJson(route('arsip.destroy-expired'))
            ->assertOk()
            ->assertJsonPath('deleted', 1);
        $this->assertDatabaseMissing('arsip_surat', ['kode_arsip' => 'SRT-2015-0001']);

        // Reports CSV export
        $this->actingAs($admin)->get(route('admin.laporan.csv'))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=utf-8');
    }
}
