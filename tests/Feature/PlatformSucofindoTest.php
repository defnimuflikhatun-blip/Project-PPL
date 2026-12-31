<?php

namespace Tests\Feature;

use App\Models\AnalisisKebutuhan;
use App\Models\HasilPelatihan;
use App\Models\JadwalPelatihan;
use App\Models\JenisPelatihan;
use App\Models\Karyawan;
use App\Models\KategoriPelatihan;
use App\Models\Kompetensi;
use App\Models\KompetensiKaryawan;
use App\Models\Pelatihan;
use App\Models\PengajuanPelatihan;
use App\Models\PesertaPelatihan;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class PlatformSucofindoTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (User::count() === 0) {
            $this->seed();
        }
    }

    /**
     * Test login page loads.
     */
    public function test_login_page_renders_successfully(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('PT SUCOFINDO');
        $response->assertSee('images/sucofindo-logo.png');
        $response->assertSee('Platform Pelatihan dan Pengembangan SDM');
        $response->assertSee('Ingat saya');
        $response->assertSee('Masuk');
        $response->assertDontSee('Platform Terpadu');
        $response->assertDontSee('Default password: password');
        $response->assertDontSee('Uji Cepat Role');
    }

    /**
     * Test admin dashboard, system menus, and approval restriction.
     */
    public function test_admin_can_access_dashboard_and_modules(): void
    {
        $admin = User::where('email', 'admin@sucofindo.co.id')->first();
        $this->actingAs($admin);

        // Dashboard
        $response = $this->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Akun Pengguna');

        // Admin has access to public catalog, schedules, and admin area
        $this->get('/pelatihan/katalog')->assertStatus(200);
        $pelatihan = Pelatihan::first();
        if ($pelatihan) {
            $this->get("/pelatihan/detail/{$pelatihan->id}")->assertStatus(200);
        }
        $this->get('/pelatihan/jadwal')->assertStatus(200);
        $this->get('/pelatihan/pengajuan')->assertStatus(200);

        // Admin Modules
        $this->get('/admin/users')->assertStatus(200);
        $this->get('/admin/roles')->assertStatus(200);
        $this->get('/admin/master-data')->assertStatus(200);
        $this->get('/admin/laporan')->assertStatus(200);
        $this->get('/admin/pengaturan')->assertStatus(200);

        // Admin is NOT allowed to access Persetujuan (must be HC or HC Pusat)
        $this->get('/pelatihan/persetujuan')->assertStatus(403);
    }

    /**
     * Test HC/HR role operational access and stage 1 verification.
     */
    public function test_hc_role_operational_access_and_verification(): void
    {
        $hc = User::where('email', 'hc@sucofindo.co.id')->first();
        $this->actingAs($hc);

        // Dashboard HC
        $response = $this->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Verifikasi HC');

        // Modules accessible by HC
        $this->get('/pelatihan/katalog')->assertStatus(200);
        $this->get('/pelatihan/persetujuan')->assertStatus(200);
        $this->get('/pelatihan/peserta')->assertStatus(200);
        $this->get('/pelatihan/presensi')->assertStatus(200);
        $this->get('/pelatihan/hasil')->assertStatus(200);
        $this->get('/sdm/kompetensi')->assertStatus(200);
        $this->get('/sdm/analisis-kebutuhan')->assertStatus(200);
        $this->get('/sdm/rencana-pengembangan')->assertStatus(200);
        $this->get('/sdm/monitoring')->assertStatus(200);

        // HC cannot access Admin settings
        $this->get('/admin/users')->assertStatus(403);
    }

    /**
     * Test HC Pusat role final approval access and cross-unit oversight.
     */
    public function test_hc_pusat_role_final_approval_access(): void
    {
        $hcPusat = User::where('email', 'hcpusat@sucofindo.co.id')->first();
        $this->actingAs($hcPusat);

        // Dashboard HC Pusat
        $response = $this->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Persetujuan Akhir');

        // Modules accessible by HC Pusat
        $this->get('/pelatihan/persetujuan')->assertStatus(200);
        $this->get('/pelatihan/jadwal')->assertStatus(200);
        $this->get('/sdm/kompetensi')->assertStatus(200);
        $this->get('/sdm/analisis-kebutuhan')->assertStatus(200);
        $this->get('/sdm/monitoring')->assertStatus(200);

        // HC Pusat cannot access Admin area
        $this->get('/admin/users')->assertStatus(403);
    }

    /**
     * Test PPT Proyek role participant workflows.
     */
    public function test_ppt_proyek_participant_access(): void
    {
        $ppt = User::where('email', 'ppt@sucofindo.co.id')->first();
        $this->actingAs($ppt);

        // Dashboard PPT
        $response = $this->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Pengajuan Saya');

        // Participant views
        $this->get('/pelatihan/katalog')->assertStatus(200);
        $pelatihan = Pelatihan::first();
        if ($pelatihan) {
            $this->get("/pelatihan/detail/{$pelatihan->id}")->assertStatus(200);
        }
        $this->get('/pelatihan/pengajuan')->assertStatus(200);
        $this->get('/pelatihan/pengajuan/buat')->assertStatus(200);
        $this->get('/pelatihan/peserta')->assertStatus(200);
        $this->get('/pelatihan/hasil')->assertStatus(200);
        $hasil = HasilPelatihan::first();
        if ($hasil) {
            $this->get("/pelatihan/sertifikat/{$hasil->id}")->assertStatus(200);
        }
        $this->get('/sdm/kompetensi')->assertStatus(200);
        $this->get('/sdm/analisis-kebutuhan')->assertStatus(200);
        $this->get('/sdm/rencana-pengembangan')->assertStatus(200);

        // PPT Proyek cannot access Persetujuan or Admin area
        $this->get('/pelatihan/persetujuan')->assertStatus(403);
        $this->get('/admin/users')->assertStatus(403);
    }

    /**
     * Test removal of unwanted elements and preservation of auth/profile across all 4 roles.
     */
    public function test_unwanted_dashboard_elements_are_removed_and_profile_preserved(): void
    {
        $roles = [
            'admin@sucofindo.co.id' => 'Administrator Sistem',
            'hc@sucofindo.co.id' => 'Staff HC Wilayah',
            'hcpusat@sucofindo.co.id' => 'Kepala HC Pusat',
            'ppt@sucofindo.co.id' => 'PTT Proyek',
        ];

        $todayDate = Carbon::now()->translatedFormat('l, d F Y');

        foreach ($roles as $email => $expectedName) {
            $user = User::where('email', $email)->first();
            $this->actingAs($user);

            $response = $this->get('/dashboard');
            $response->assertStatus(200);

            // 1. Unwanted elements must NOT be present
            $response->assertDontSee('Uji Role');
            $response->assertDontSee('Ganti Akun Cepat (Testing)');
            $response->assertDontSee('Mode Administrasi Sistem &amp; Hak Akses', false);
            $response->assertDontSee('Mode Administrasi Sistem & Hak Akses');
            $response->assertDontSee($todayDate);

            // 2. Profile, role, and logout must be preserved
            $response->assertSee($expectedName);
            $response->assertSee('Keluar (Logout)');
            $response->assertSee(route('logout'));

            // 3. Official logo must be present
            $response->assertSee('images/sucofindo-logo.png');
        }
    }

    /**
     * Test dynamic statistics from database across all 4 roles.
     */
    public function test_dashboard_statistics_are_dynamic_for_all_roles(): void
    {
        // 1. Admin dynamic statistics
        $admin = User::where('email', 'admin@sucofindo.co.id')->first();
        $this->actingAs($admin);
        $response = $this->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee((string) User::count());
        $response->assertSee((string) Pelatihan::count());
        $response->assertSee('Akun Pengguna');
        $response->assertSee('Total Data Master');
        $response->assertSee('Kategori Pelatihan');
        $response->assertSee('Standar Kompetensi');
        $response->assertSee('Program Pelatihan');

        // 2. HC/HR dynamic statistics
        $hc = User::where('email', 'hc@sucofindo.co.id')->first();
        $this->actingAs($hc);
        $response = $this->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Perlu Diverifikasi');
        $response->assertSee('Peserta Terdaftar');
        $response->assertSee('Jadwal Pelatihan');
        $response->assertSee('Pelaksanaan Kelas');

        // 3. HC Pusat dynamic statistics
        $hcPusat = User::where('email', 'hcpusat@sucofindo.co.id')->first();
        $this->actingAs($hcPusat);
        $response = $this->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Menunggu Persetujuan Akhir');
        $response->assertSee('Jumlah Peserta');
        $response->assertSee('Program Pelatihan');
        $response->assertSee('Laporan Lintas Unit');

        // 4. PPT Proyek dynamic statistics and data isolation
        $ppt = User::where('email', 'ppt@sucofindo.co.id')->first();
        $this->actingAs($ppt);
        $response = $this->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Katalog Pelatihan');
        $response->assertSee('Pengajuan Saya');
        $response->assertSee('Jadwal Relevan');
        $response->assertSee('Sertifikat Saya');
    }

    /**
     * Test admin user management page element removal, preserved columns, and live search.
     */
    public function test_admin_user_management_elements_and_live_search(): void
    {
        $admin = User::where('email', 'admin@sucofindo.co.id')->first();
        $this->actingAs($admin);

        // 1. Initial page load
        $response = $this->get('/admin/users');
        $response->assertStatus(200);

        // Filter elements, loading icon, X button, and live search helper text must be removed
        $response->assertDontSee('Data Role &amp; Hak Akses', false);
        $response->assertDontSee('Data Role & Hak Akses');
        $response->assertDontSee('Semua Role');
        $response->assertDontSee('<button type="submit" class="btn btn-scf-primary w-100"><i class="bi bi-funnel me-1"></i> Filter</button>', false);
        $response->assertDontSee('search-spinner');
        $response->assertDontSee('spinner-border');
        $response->assertDontSee('clear-search-btn');
        $response->assertDontSee('Pencarian otomatis aktif (live search)');
        $response->assertDontSee('Pencarian otomatis aktif');

        // Required headers and columns must be preserved
        $response->assertSee('Manajemen Pengguna Sistem');
        $response->assertSee('Kelola akun pengguna, penugasan role');
        $response->assertSee('Nama Pengguna');
        $response->assertSee('Alamat Email');
        $response->assertSee('Role Akses');
        $response->assertSee('Profil Karyawan');
        $response->assertSee('Tanggal Terdaftar');
        $response->assertSee('Aksi Ubah Role');
        $response->assertSee('Ganti Role');
        $response->assertSee('id="live-search-input"', false);
        $response->assertSee('placeholder="Cari nama atau email pengguna..."', false);

        // 2. Roles page must not have 'Kelola Pengguna' button in header
        $rolesResponse = $this->get('/admin/roles');
        $rolesResponse->assertStatus(200);
        $rolesResponse->assertDontSee('<i class="bi bi-people me-1"></i> Kelola Pengguna', false);

        // 3. Live search by single letter / name (case-insensitive)
        $searchAjax = $this->get('/admin/users?q=b', ['X-Requested-With' => 'XMLHttpRequest']);
        $searchAjax->assertStatus(200);
        $searchAjax->assertSee('Bambang Irawan');

        // Uppercase search
        $searchUpper = $this->get('/admin/users?q=BAMBANG', ['X-Requested-With' => 'XMLHttpRequest']);
        $searchUpper->assertStatus(200);
        $searchUpper->assertSee('Bambang Irawan');

        // 4. Live search by email
        $searchEmail = $this->get('/admin/users?q=admin@sucofindo.co.id', ['X-Requested-With' => 'XMLHttpRequest']);
        $searchEmail->assertStatus(200);
        $searchEmail->assertSee('Administrator Sistem');

        // 5. Live search with no results
        $searchEmpty = $this->get('/admin/users?q=penggunatidakditemukanxyz999', ['X-Requested-With' => 'XMLHttpRequest']);
        $searchEmpty->assertStatus(200);
        $searchEmpty->assertSee('Pengguna tidak ditemukan');

        // 6. Cleared search query returns all users
        $searchReset = $this->get('/admin/users?q=', ['X-Requested-With' => 'XMLHttpRequest']);
        $searchReset->assertStatus(200);
        $searchReset->assertSee('Administrator Sistem');
        $searchReset->assertSee('Bambang Irawan');
    }

    /**
     * Test User Role change modal buttons, confirmation, and protection for the last admin.
     */
    public function test_user_role_change_modal_and_admin_protection(): void
    {
        $admin = User::where('email', 'admin@sucofindo.co.id')->first();
        $this->actingAs($admin);

        // 1. Check user management page for modal elements
        $response = $this->get('/admin/users');
        $response->assertStatus(200);
        $response->assertSee('Simpan Perubahan');
        $response->assertSee('Batal');
        $response->assertSee('onsubmit="return confirm(', false);

        // 2. Protection: last admin cannot be demoted to non-admin
        $hcRole = Role::where('slug', 'hc')->first();
        $updateAdminAttempt = $this->patch("/admin/users/{$admin->id}/role", [
            'role_id' => $hcRole->id,
        ]);
        $updateAdminAttempt->assertSessionHas('error');
        $this->assertStringContainsString('Tidak dapat mengubah role', session('error'));

        // Admin role must still be admin in database
        $admin->refresh();
        $this->assertEquals('admin', $admin->role->slug);

        // 3. Changing role for a non-admin user works properly
        $pptUser = User::where('email', 'ppt@sucofindo.co.id')->first();
        $originalRoleId = $pptUser->role_id;
        $hcPusatRole = Role::where('slug', 'hc_pusat')->first();

        $updateUser = $this->patch("/admin/users/{$pptUser->id}/role", [
            'role_id' => $hcPusatRole->id,
        ]);
        $updateUser->assertSessionHas('success');

        $pptUser->refresh();
        $this->assertEquals($hcPusatRole->id, $pptUser->role_id);

        // Restore original role for other tests
        $pptUser->update(['role_id' => $originalRoleId]);
    }

    /**
     * Test Katalog Pelatihan filters removed, full-width search bar, and live search functionality.
     */
    public function test_katalog_pelatihan_filters_removed_and_live_search(): void
    {
        $user = User::where('email', 'ppt@sucofindo.co.id')->first();
        $this->actingAs($user);

        // 1. Check katalog page has removed filters and has full-width live search bar
        $response = $this->get('/pelatihan/katalog');
        $response->assertStatus(200);

        // Must NOT see old filters
        $response->assertDontSee('Semua Kategori');
        $response->assertDontSee('Semua Jenis Pelatihan');
        $response->assertDontSee('Filter</button>', false);
        $response->assertDontSee('bi-funnel');

        // Must see search input with exact placeholder
        $response->assertSee('id="katalog-search-input"', false);
        $response->assertSee('placeholder="Cari nama atau kode pelatihan..."', false);

        // 2. Live search by name (case insensitive)
        $firstPelatihan = Pelatihan::first();
        $this->assertNotNull($firstPelatihan);

        $nameSearchLower = strtolower(substr($firstPelatihan->nama, 0, 5));
        $searchAjax = $this->get('/pelatihan/katalog?q='.$nameSearchLower, ['X-Requested-With' => 'XMLHttpRequest']);
        $searchAjax->assertStatus(200);
        $searchAjax->assertSee($firstPelatihan->nama);

        $nameSearchUpper = strtoupper(substr($firstPelatihan->nama, 0, 5));
        $searchAjaxUpper = $this->get('/pelatihan/katalog?q='.$nameSearchUpper, ['X-Requested-With' => 'XMLHttpRequest']);
        $searchAjaxUpper->assertStatus(200);
        $searchAjaxUpper->assertSee($firstPelatihan->nama);

        // 3. Live search by code
        $codeSearch = $firstPelatihan->kode;
        $searchCode = $this->get('/pelatihan/katalog?q='.$codeSearch, ['X-Requested-With' => 'XMLHttpRequest']);
        $searchCode->assertStatus(200);
        $searchCode->assertSee($firstPelatihan->nama);

        // 4. Live search with empty string returns full catalog
        $searchEmpty = $this->get('/pelatihan/katalog?q=', ['X-Requested-With' => 'XMLHttpRequest']);
        $searchEmpty->assertStatus(200);
        $searchEmpty->assertSee($firstPelatihan->nama);

        // 5. Live search with non-existent query returns 'Pelatihan tidak ditemukan'
        $searchNotFound = $this->get('/pelatihan/katalog?q=pelatihantidakadamisterius999', ['X-Requested-With' => 'XMLHttpRequest']);
        $searchNotFound->assertStatus(200);
        $searchNotFound->assertSee('Pelatihan tidak ditemukan');
    }

    /**
     * Test Laporan page has removed the 4 summary cards and has Export ke Excel button.
     */
    public function test_admin_laporan_page_removed_summary_cards_and_has_export_excel_button(): void
    {
        $admin = User::where('email', 'admin@sucofindo.co.id')->first();
        $this->actingAs($admin);

        $response = $this->get('/admin/laporan');
        $response->assertStatus(200);

        // 1. The 4 summary cards must be removed
        $response->assertDontSee('Total Program');
        $response->assertDontSee('Total Pengajuan');
        $response->assertDontSee('Kelulusan Kompeten');
        $response->assertDontSee('<div class="stat-card">', false);

        // 2. Button Cetak Dokumen Laporan replaced by Export ke Excel
        $response->assertDontSee('Cetak Dokumen Laporan');
        $response->assertSee('Export ke Excel');
        $response->assertSee(route('admin.laporan.export'));

        // 3. Dynamic table columns must be present
        $response->assertSee('REKAPITULASI PELAKSANAAN PELATIHAN');
        $response->assertSee('Nama Program Pelatihan');
        $response->assertSee('Kategori');
        $response->assertSee('Jenis Pelatihan');
        $response->assertSee('Total Batch');
        $response->assertSee('Peserta Terdaftar');
        $response->assertSee('Peserta Lulus');
        $response->assertSee('Tingkat Kelulusan');
    }

    /**
     * Test Export ke Excel downloads valid .xlsx spreadsheet with dynamic content.
     */
    public function test_admin_laporan_export_excel_downloads_xlsx_file(): void
    {
        $admin = User::where('email', 'admin@sucofindo.co.id')->first();
        $this->actingAs($admin);

        $currentYear = date('Y');
        $response = $this->get('/admin/laporan/export-excel');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->assertHeader('Content-Disposition', 'attachment; filename=Laporan_Pelatihan_SDM_'.$currentYear.'.xlsx');

        // Verify spreadsheet content by loading it
        $content = $response->streamedContent();
        $this->assertNotEmpty($content);

        $tempFile = tempnam(sys_get_temp_dir(), 'xlsx_test');
        file_put_contents($tempFile, $content);

        try {
            $spreadsheet = IOFactory::load($tempFile);
            $sheet = $spreadsheet->getActiveSheet();

            $this->assertEquals('PT SUCOFINDO (PERSERO)', $sheet->getCell('A1')->getValue());
            $this->assertEquals('LAPORAN & REKAPITULASI PELAKSANAAN PELATIHAN SDM', $sheet->getCell('A2')->getValue());
            $this->assertEquals('Periode / Tahun:', $sheet->getCell('A4')->getValue());
            $this->assertEquals($currentYear, $sheet->getCell('B4')->getValue());

            // Check header columns
            $this->assertEquals('Kode Program', $sheet->getCell('B7')->getValue());
            $this->assertEquals('Nama Program Pelatihan', $sheet->getCell('C7')->getValue());
            $this->assertEquals('Peserta Terdaftar', $sheet->getCell('G7')->getValue());
            $this->assertEquals('Peserta Lulus', $sheet->getCell('H7')->getValue());
        } finally {
            if (file_exists($tempFile)) {
                unlink($tempFile);
            }
        }
    }

    /**
     * Test PTT Proyek account name display, karyawan data preservation, and form pengajuan.
     */
    public function test_login_ptt_proyek_account_name_and_form_pengajuan(): void
    {
        $ppt = User::where('email', 'ppt@sucofindo.co.id')->first();
        $this->actingAs($ppt);

        // 1. Account name in dashboard / navbar is PTT Proyek, not Bambang Irawan
        $this->assertEquals('PTT Proyek', $ppt->name);
        $dashboardResponse = $this->get('/dashboard');
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('PTT Proyek');
        $dashboardResponse->assertDontSee('Bambang Irawan (PPT Proyek)');

        // 2. Participant name remains stored on karyawan data
        $this->assertNotNull($ppt->karyawan);
        $this->assertStringContainsString('Bambang Irawan', $ppt->karyawan->nama);

        // 3. Form pengajuan pelatihan has empty nama_pemohon with placeholder
        $formResponse = $this->get('/pelatihan/pengajuan/buat');
        $formResponse->assertStatus(200);
        $formResponse->assertSee('name="nama_pemohon"', false);
        $formResponse->assertSee('value=""', false);
        $formResponse->assertSee('placeholder="Masukkan nama pemohon"', false);
        $formResponse->assertDontSee('value="Bambang Irawan, S.T."', false);
        $formResponse->assertDontSee('Pilih Karyawan');

        // 4. Dropdown uses exact placeholder 'Pilih Jadwal Tersedia', NOT '-- Pilih Jadwal Tersedia --'
        $formResponse->assertSee('<option value="">Pilih Jadwal Tersedia</option>', false);
        $formResponse->assertDontSee('-- Pilih Jadwal Tersedia --');

        // 5. Test validation: nama_pemohon is required
        $availableJadwal = JadwalPelatihan::where('status', 'terjadwal')
            ->where('mulai_pada', '>=', now()->startOfDay())
            ->first();

        $emptyNameAttempt = $this->post('/pelatihan/pengajuan', [
            'jadwal_pelatihan_id' => $availableJadwal->id,
            'nama_pemohon' => '',
            'alasan' => 'Uji validasi kosong',
        ]);
        $emptyNameAttempt->assertSessionHasErrors('nama_pemohon');

        // 6. Test validation if jadwal is full
        $fullJadwal = JadwalPelatihan::create([
            'pelatihan_id' => Pelatihan::first()->id,
            'mulai_pada' => now()->addDays(20),
            'selesai_pada' => now()->addDays(25),
            'kuota' => 0,
            'metode' => 'tatap_muka',
            'status' => 'terjadwal',
        ]);

        $attemptFull = $this->post('/pelatihan/pengajuan', [
            'jadwal_pelatihan_id' => $fullJadwal->id,
            'nama_pemohon' => 'Bambang Irawan, S.T.',
            'alasan' => 'Uji kuota penuh',
        ]);
        $attemptFull->assertSessionHas('error');
    }

    /**
     * Test Daftar Pengajuan Pelatihan search and removal of total count text.
     */
    public function test_daftar_pengajuan_pelatihan_search_and_elements(): void
    {
        $user = User::where('email', 'admin@sucofindo.co.id')->first();
        $this->actingAs($user);

        // 1. Initial page load
        $response = $this->get('/pelatihan/pengajuan');
        $response->assertStatus(200);

        // 'Total: X pengajuan' text must be removed
        $response->assertDontSee('Total: <strong>', false);

        // Search input must be present
        $response->assertSee('id="pengajuan-search-input"', false);
        $response->assertSee('placeholder="Cari pemohon, pelatihan, alasan, status..."', false);

        $firstPengajuan = PengajuanPelatihan::with(['karyawan', 'jadwalPelatihan.pelatihan'])->first();
        $this->assertNotNull($firstPengajuan);

        // 2. Search by applicant name via AJAX
        $searchName = $this->get('/pelatihan/pengajuan?search='.urlencode(substr($firstPengajuan->karyawan->nama, 0, 5)), ['X-Requested-With' => 'XMLHttpRequest']);
        $searchName->assertStatus(200);
        $searchName->assertSee($firstPengajuan->karyawan->nama);

        // 3. Search by program name via AJAX
        $programName = $firstPengajuan->jadwalPelatihan->pelatihan->nama;
        $searchProg = $this->get('/pelatihan/pengajuan?search='.urlencode(substr($programName, 0, 8)), ['X-Requested-With' => 'XMLHttpRequest']);
        $searchProg->assertStatus(200);
        $searchProg->assertSee($programName);

        // 4. Cleared search restores full list
        $searchEmpty = $this->get('/pelatihan/pengajuan?search=', ['X-Requested-With' => 'XMLHttpRequest']);
        $searchEmpty->assertStatus(200);
        $searchEmpty->assertSee($firstPengajuan->karyawan->nama);
    }

    /**
     * Test Peserta Pelatihan Resmi layout, search position, and button removal.
     */
    public function test_peserta_pelatihan_resmi_search_and_button_removal(): void
    {
        $user = User::where('email', 'admin@sucofindo.co.id')->first();
        $this->actingAs($user);

        // 1. Initial page load
        $response = $this->get('/pelatihan/peserta');
        $response->assertStatus(200);

        // Buttons 'Data Presensi' and 'Hasil & Sertifikat' must be removed
        $response->assertDontSee('btn-outline-primary me-2', false);
        $response->assertDontSee('<i class="bi bi-qr-code-scan me-1"></i> Data Presensi', false);
        $response->assertDontSee('<i class="bi bi-patch-check me-1"></i> Hasil &amp; Sertifikat', false);

        // Layout check: Search input must NOT be placed next to title (not in col-md-5 beside col-md-7)
        $response->assertDontSee('<div class="col-md-5">', false);

        // Search input must be present with exact placeholder
        $response->assertSee('id="peserta-search-input"', false);
        $response->assertSee('placeholder="Cari nama peserta, NIK, unit kerja, atau pelatihan..."', false);

        $firstPeserta = PesertaPelatihan::with(['pengajuanPelatihan.karyawan', 'pengajuanPelatihan.jadwalPelatihan.pelatihan'])->first();
        if ($firstPeserta) {
            $karyawan = $firstPeserta->pengajuanPelatihan->karyawan;
            // 2. Search by participant name via AJAX
            $searchName = $this->get('/pelatihan/peserta?search='.urlencode(substr($karyawan->nama, 0, 5)), ['X-Requested-With' => 'XMLHttpRequest']);
            $searchName->assertStatus(200);
            $searchName->assertSee($karyawan->nama);

            // 3. Search by NIK via AJAX
            $searchNik = $this->get('/pelatihan/peserta?search='.urlencode($karyawan->nomor_induk), ['X-Requested-With' => 'XMLHttpRequest']);
            $searchNik->assertStatus(200);
            $searchNik->assertSee($karyawan->nomor_induk);

            // 4. Search by jabatan via AJAX
            if ($karyawan->jabatan) {
                $searchJabatan = $this->get('/pelatihan/peserta?search='.urlencode(substr($karyawan->jabatan, 0, 5)), ['X-Requested-With' => 'XMLHttpRequest']);
                $searchJabatan->assertStatus(200);
                $searchJabatan->assertSee($karyawan->jabatan);
            }

            // 5. Cleared search restores full list
            $searchEmpty = $this->get('/pelatihan/peserta?search=', ['X-Requested-With' => 'XMLHttpRequest']);
            $searchEmpty->assertStatus(200);
            $searchEmpty->assertSee($karyawan->nama);
        }
    }

    /**
     * Test Analisis Kebutuhan Pelatihan (TNA) search and layout elements.
     */
    public function test_analisis_kebutuhan_pelatihan_search_and_elements(): void
    {
        $user = User::where('email', 'admin@sucofindo.co.id')->first();
        $this->actingAs($user);

        // 1. Initial page load
        $response = $this->get('/sdm/analisis-kebutuhan');
        $response->assertStatus(200);

        // Title and description must be preserved
        $response->assertSee('Analisis Kebutuhan Pelatihan (TNA)');
        $response->assertSee('Identifikasi gap kompetensi dan rekomendasi program diklat');

        // Search input must be present with exact placeholder
        $response->assertSee('id="analisis-search-input"', false);
        $response->assertSee('placeholder="Cari nama karyawan, NIK, kompetensi, prioritas, atau rekomendasi pelatihan..."', false);

        $firstTna = AnalisisKebutuhan::with(['karyawan', 'kompetensi', 'pelatihan'])->first();
        if ($firstTna) {
            // 2. Search by employee name via AJAX
            $searchEmp = $this->get('/sdm/analisis-kebutuhan?search='.urlencode(substr($firstTna->karyawan->nama, 0, 5)), ['X-Requested-With' => 'XMLHttpRequest']);
            $searchEmp->assertStatus(200);
            $searchEmp->assertSee($firstTna->karyawan->nama);

            // 3. Search by competency name via AJAX
            $searchKomp = $this->get('/sdm/analisis-kebutuhan?search='.urlencode(substr($firstTna->kompetensi->nama, 0, 5)), ['X-Requested-With' => 'XMLHttpRequest']);
            $searchKomp->assertStatus(200);
            $searchKomp->assertSee($firstTna->kompetensi->nama);

            // 4. Search by priority via AJAX
            $searchPrio = $this->get('/sdm/analisis-kebutuhan?search='.urlencode($firstTna->prioritas), ['X-Requested-With' => 'XMLHttpRequest']);
            $searchPrio->assertStatus(200);
            $searchPrio->assertSee($firstTna->karyawan->nama);

            // 5. Cleared search restores full list
            $searchEmpty = $this->get('/sdm/analisis-kebutuhan?search=', ['X-Requested-With' => 'XMLHttpRequest']);
            $searchEmpty->assertStatus(200);
            $searchEmpty->assertSee($firstTna->karyawan->nama);
        }
    }

    /**
     * Test Hasil Evaluasi & Sertifikat live search functionality.
     */
    public function test_hasil_evaluasi_sertifikat_live_search(): void
    {
        $user = User::where('email', 'admin@sucofindo.co.id')->first();
        $this->actingAs($user);

        // 1. View page has search bar
        $response = $this->get('/pelatihan/hasil');
        $response->assertStatus(200);
        $response->assertSee('id="hasil-search-input"', false);
        $response->assertSee('placeholder="Cari nama peserta, program pelatihan, nomor sertifikat, atau status kelulusan..."', false);

        $firstHasil = HasilPelatihan::first();
        $this->assertNotNull($firstHasil);

        // 2. Live search by certificate number
        if ($firstHasil->nomor_sertifikat) {
            $searchCert = $this->get('/pelatihan/hasil?q='.substr($firstHasil->nomor_sertifikat, 0, 8), ['X-Requested-With' => 'XMLHttpRequest']);
            $searchCert->assertStatus(200);
            $searchCert->assertSee($firstHasil->nomor_sertifikat);
        }

        // 3. Live search by status
        $searchStatus = $this->get('/pelatihan/hasil?q='.$firstHasil->status_kelulusan, ['X-Requested-With' => 'XMLHttpRequest']);
        $searchStatus->assertStatus(200);
        $searchStatus->assertSee(number_format($firstHasil->nilai, 1));

        // 4. Cleared search restores full list
        $searchEmpty = $this->get('/pelatihan/hasil?q=', ['X-Requested-With' => 'XMLHttpRequest']);
        $searchEmpty->assertStatus(200);
        $searchEmpty->assertSee(number_format($firstHasil->nilai, 1));
    }

    /**
     * Test Kompetensi sidebar title, page heading, scoping to PTT Proyek, and live search.
     */
    public function test_kompetensi_sidebar_page_title_scoping_and_live_search(): void
    {
        $ppt = User::where('email', 'ppt@sucofindo.co.id')->first();
        $this->actingAs($ppt);

        // 1. Sidebar menu name is 'Kompetensi', not 'Profil & Kompetensi'
        $response = $this->get('/sdm/kompetensi');
        $response->assertStatus(200);
        $response->assertSee('<span>Kompetensi</span>', false);
        $response->assertDontSee('<span>Profil &amp; Kompetensi</span>', false);

        // 2. Page title and heading is 'Kompetensi Karyawan'
        $response->assertSee('<h3 class="fw-bold text-dark mb-1">Kompetensi Karyawan</h3>', false);

        // 3. For PTT Proyek, only their own competencies are displayed
        $pptKaryawanId = $ppt->karyawan->id;
        $pptCompetencies = KompetensiKaryawan::where('karyawan_id', $pptKaryawanId)->get();
        foreach ($pptCompetencies as $kc) {
            $response->assertSee($kc->kompetensi->nama);
        }

        // 4. Live search input exists
        $response->assertSee('id="kompetensi-search-input"', false);
        $response->assertSee('placeholder="Cari nama karyawan atau bidang kompetensi..."', false);

        // 5. Live search by competence name
        if ($pptCompetencies->isNotEmpty()) {
            $firstKomp = $pptCompetencies->first()->kompetensi;
            $searchKomp = $this->get('/sdm/kompetensi?q='.substr($firstKomp->nama, 0, 5), ['X-Requested-With' => 'XMLHttpRequest']);
            $searchKomp->assertStatus(200);
            $searchKomp->assertSee($firstKomp->nama);

            // Cleared search returns results
            $searchEmpty = $this->get('/sdm/kompetensi?q=', ['X-Requested-With' => 'XMLHttpRequest']);
            $searchEmpty->assertStatus(200);
            $searchEmpty->assertSee($firstKomp->nama);
        }
    }

    /**
     * Test Admin permissions: can manage catalog & admin modules, but restricted from pengajuan.
     */
    public function test_admin_permissions_catalog_crud_and_pengajuan_restriction(): void
    {
        $admin = User::where('email', 'admin@sucofindo.co.id')->first();
        $this->actingAs($admin);

        // 1. Admin sees "Tambah Program Pelatihan" button on catalog
        $response = $this->get('/pelatihan/katalog');
        $response->assertStatus(200);
        $response->assertSee('Tambah Program Pelatihan');
        // Admin does NOT see pengajuan button in catalog header or cards
        $response->assertDontSee('Form Pengajuan Pelatihan');
        $response->assertDontSee('Ajukan Pelatihan Baru');

        // 2. Admin cannot access pengajuan create page
        $this->get('/pelatihan/pengajuan/buat')->assertStatus(403);

        // 3. Admin cannot submit pengajuan
        $this->post('/pelatihan/pengajuan', [
            'jadwal_pelatihan_id' => 1,
            'alasan' => 'Test admin pengajuan',
        ])->assertStatus(403);

        // 4. Admin can create new training program
        $kategori = KategoriPelatihan::first();
        $jenis = JenisPelatihan::first();
        $createResponse = $this->from(route('pelatihan.katalog'))->post('/pelatihan/store', [
            'nama' => 'Pelatihan Uji Admin '.uniqid(),
            'kategori_pelatihan_id' => $kategori ? $kategori->id : 1,
            'jenis_pelatihan_id' => $jenis ? $jenis->id : 1,
            'durasi_jam' => 16,
            'deskripsi' => 'Deskripsi program pelatihan uji admin oleh Antigravity.',
        ]);
        $createResponse->assertRedirect(route('pelatihan.katalog'));
        $createResponse->assertSessionHas('success');
    }

    /**
     * Test catalog form dropdown placeholders and validation.
     */
    public function test_katalog_dropdown_placeholders_and_validation(): void
    {
        $admin = User::where('email', 'admin@sucofindo.co.id')->first();
        $this->actingAs($admin);

        $response = $this->get('/pelatihan/katalog');
        $response->assertStatus(200);
        $response->assertSee('Pilih Kategori');
        $response->assertSee('Pilih Jenis');

        // Validation error when submitting without required category and jenis
        $invalidSubmit = $this->post('/pelatihan/store', [
            'nama' => 'Program Tanpa Kategori',
            'kategori_pelatihan_id' => '',
            'jenis_pelatihan_id' => '',
            'durasi_jam' => 8,
            'deskripsi' => 'Deskripsi uji',
        ]);
        $invalidSubmit->assertSessionHasErrors(['kategori_pelatihan_id', 'jenis_pelatihan_id']);
    }

    /**
     * Test Persetujuan Pelatihan live search and scoped access.
     */
    public function test_persetujuan_live_search_and_tiered_approval(): void
    {
        $hc = User::where('email', 'hc@sucofindo.co.id')->first();
        $this->actingAs($hc);

        // 1. Page renders with search input
        $response = $this->get('/pelatihan/persetujuan');
        $response->assertStatus(200);
        $response->assertSee('id="persetujuan-search-input"', false);
        $response->assertSee('placeholder="Cari nama pemohon, NIK, program pelatihan, atau status pengajuan..."', false);

        // 2. Live search AJAX query for pending HC approval
        $pengajuanHC = PengajuanPelatihan::where('status', 'diajukan')->with(['karyawan', 'jadwalPelatihan.pelatihan'])->first();
        if (! $pengajuanHC) {
            $pengajuanHC = PengajuanPelatihan::first();
            if ($pengajuanHC) {
                $pengajuanHC->update(['status' => 'diajukan']);
            }
        }

        if ($pengajuanHC && $pengajuanHC->karyawan) {
            $search = $this->get('/pelatihan/persetujuan?search='.urlencode($pengajuanHC->karyawan->nama), ['X-Requested-With' => 'XMLHttpRequest']);
            $search->assertStatus(200);
            $search->assertSee($pengajuanHC->karyawan->nama);

            // Cleared search restores list
            $clear = $this->get('/pelatihan/persetujuan?search=', ['X-Requested-With' => 'XMLHttpRequest']);
            $clear->assertStatus(200);
            $clear->assertSee($pengajuanHC->karyawan->nama);
        }
    }

    /**
     * Test Input Nilai text autocomplete validation and certificate generation.
     */
    public function test_input_nilai_autocomplete_and_certificate_validation(): void
    {
        $hc = User::where('email', 'hc@sucofindo.co.id')->first();
        $this->actingAs($hc);

        $response = $this->get('/pelatihan/hasil');
        $response->assertStatus(200);
        $response->assertSee('id="input_cari_peserta"', false);
        $response->assertSee('placeholder="Ketik nama peserta atau NIK..."', false);
        $response->assertDontSee('id="peserta_terkonfirmasi_box"', false);

        // Submitting with non-existent participant name fails
        $invalidSubmit = $this->post('/pelatihan/hasil', [
            'peserta_search' => 'Nama Tidak Ada Di Sistem 999',
            'nilai' => 85,
            'catatan' => 'Uji validasi peserta tidak ditemukan',
        ]);
        $invalidSubmit->assertSessionHas('error');
    }

    /**
     * Test Laporan Pelatihan access permissions across roles (admin, hc, hc_pusat, ppt).
     */
    public function test_laporan_pelatihan_access_permissions_across_roles(): void
    {
        $admin = User::where('email', 'admin@sucofindo.co.id')->first();
        $hc = User::where('email', 'hc@sucofindo.co.id')->first();
        $hcPusat = User::where('email', 'hcpusat@sucofindo.co.id')->first();
        $ppt = User::where('email', 'ppt@sucofindo.co.id')->first();

        // 1. Admin can access Laporan and export Excel
        $this->actingAs($admin);
        $this->get('/admin/laporan')->assertStatus(200);
        $this->get('/admin/laporan/export-excel')->assertStatus(200);

        // 2. HC can access Laporan and export Excel (resolving previous 403 error)
        $this->actingAs($hc);
        $this->get('/admin/laporan')->assertStatus(200);
        $this->get('/admin/laporan/export-excel')->assertStatus(200);

        // 3. HC Pusat can access Laporan and export Excel
        $this->actingAs($hcPusat);
        $this->get('/admin/laporan')->assertStatus(200);
        $this->get('/admin/laporan/export-excel')->assertStatus(200);

        // 4. PTT Proyek is restricted and receives 403
        $this->actingAs($ppt);
        $this->get('/admin/laporan')->assertStatus(403);
        $this->get('/admin/laporan/export-excel')->assertStatus(403);
    }

    /**
     * Test SDM Direktori PPT Proyek & Karyawan: filters removed and live search active.
     */
    public function test_sdm_ppt_proyek_directory_filters_removed_and_live_search(): void
    {
        $hc = User::where('email', 'hc@sucofindo.co.id')->first();
        $this->actingAs($hc);

        // 1. Visit directory page
        $response = $this->get('/sdm/ppt-proyek');
        $response->assertStatus(200);

        // 2. Filter unit kerja dropdown and Cari button must be removed
        $response->assertDontSee('Semua Unit Kerja / Divisi');
        $response->assertDontSee('<button type="submit" class="btn btn-scf-primary w-100"><i class="bi bi-funnel me-1"></i> Cari</button>', false);

        // 3. Search input exists with placeholder
        $response->assertSee('id="ppt-search-input"', false);
        $response->assertSee('placeholder="Cari nama, NIK, unit kerja, atau jabatan personil..."', false);

        // 4. Test live search by initial (e.g. 'ba')
        $searchInitial = $this->get('/sdm/ppt-proyek?q=ba', ['X-Requested-With' => 'XMLHttpRequest']);
        $searchInitial->assertStatus(200);
        $searchInitial->assertSee('Bambang Irawan');

        // 5. Test live search by NIK ('SCF-2024-001')
        $searchNIK = $this->get('/sdm/ppt-proyek?q=SCF-2024-001', ['X-Requested-With' => 'XMLHttpRequest']);
        $searchNIK->assertStatus(200);
        $searchNIK->assertSee('SCF-2024-001');

        // 6. Test empty search restores full list
        $searchEmpty = $this->get('/sdm/ppt-proyek?q=', ['X-Requested-With' => 'XMLHttpRequest']);
        $searchEmpty->assertStatus(200);
        $searchEmpty->assertSee('Bambang Irawan');
    }

    /**
     * Test SDM Buat Target Rencana Pengembangan SDM modal: autocomplete and placeholders.
     */
    public function test_sdm_rencana_modal_autocomplete_placeholders_and_validation(): void
    {
        $hc = User::where('email', 'hc@sucofindo.co.id')->first();
        $this->actingAs($hc);

        $response = $this->get('/sdm/rencana-pengembangan');
        $response->assertStatus(200);

        // 1. Check autocomplete input and placeholders
        $response->assertSee('id="rencana_karyawan_search"', false);
        $response->assertSee('placeholder="Ketik nama karyawan atau NIK..."', false);
        $response->assertSee('Pilih Kompetensi');
        $response->assertSee('Pilih Program Pelatihan');
        $response->assertDontSee('-- Pilih Kompetensi Acuan --');
        $response->assertDontSee('-- Hubungkan dengan Katalog Pelatihan --');
        $response->assertDontSee('id="rencana_karyawan_feedback"', false);
        $response->assertDontSee('btn-batal-pilih');

        // 2. Validation fails without valid karyawan_id
        $invalidSubmit = $this->post('/sdm/rencana-pengembangan', [
            'karyawan_id' => '',
            'kompetensi_id' => 1,
            'target_kompetensi' => 'Target Uji',
        ]);
        $invalidSubmit->assertSessionHasErrors(['karyawan_id']);

        // 3. Valid submission succeeds
        $karyawan = Karyawan::first();
        $kompetensi = Kompetensi::first();
        $validSubmit = $this->post('/sdm/rencana-pengembangan', [
            'karyawan_id' => $karyawan->id,
            'kompetensi_id' => $kompetensi->id,
            'target_kompetensi' => 'Sertifikasi Uji Antigravity '.uniqid(),
            'mulai_pada' => date('Y-m-d'),
            'target_selesai_pada' => date('Y-m-d', strtotime('+1 month')),
        ]);
        $validSubmit->assertSessionHas('success');
    }

    /**
     * Test SDM Pemetaan Kompetensi modal: autocomplete, placeholders, and level values.
     */
    public function test_sdm_kompetensi_modal_autocomplete_placeholders_and_gap_calc(): void
    {
        $hc = User::where('email', 'hc@sucofindo.co.id')->first();
        $this->actingAs($hc);

        $response = $this->get('/sdm/kompetensi');
        $response->assertStatus(200);

        // 1. Check autocomplete input and placeholders
        $response->assertSee('id="kompetensi_karyawan_search"', false);
        $response->assertSee('placeholder="Ketik nama karyawan atau NIK..."', false);
        $response->assertSee('Pilih Kompetensi');
        $response->assertSee('Pilih Tingkat');
        $response->assertSee('Target Jabatan');
        $response->assertDontSee('-- Pilih Kompetensi --');
        $response->assertDontSee('id="kompetensi_karyawan_feedback"', false);
        $response->assertDontSee('btn-batal-pilih');

        // 2. Valid submission saves tingkat_saat_ini and tingkat_dibutuhkan
        $karyawan = Karyawan::first();
        $kompetensi = Kompetensi::first();
        $validSubmit = $this->post('/sdm/kompetensi', [
            'karyawan_id' => $karyawan->id,
            'kompetensi_id' => $kompetensi->id,
            'tingkat_saat_ini' => 2,
            'tingkat_dibutuhkan' => 4,
        ]);
        $validSubmit->assertSessionHas('success');

        // Verify in database
        $saved = KompetensiKaryawan::where('karyawan_id', $karyawan->id)
            ->where('kompetensi_id', $kompetensi->id)
            ->first();
        $this->assertNotNull($saved);
        $this->assertEquals(2, $saved->tingkat_saat_ini);
        $this->assertEquals(4, $saved->tingkat_dibutuhkan);
        // Gap is 4 - 2 = 2
        $this->assertEquals(2, $saved->tingkat_dibutuhkan - $saved->tingkat_saat_ini);
    }

    /**
     * Test SDM Analisis Kebutuhan Pelatihan modal: autocomplete, placeholders, and priority.
     */
    public function test_sdm_analisis_modal_autocomplete_placeholders_and_validation(): void
    {
        $hc = User::where('email', 'hc@sucofindo.co.id')->first();
        $this->actingAs($hc);

        $response = $this->get('/sdm/analisis-kebutuhan');
        $response->assertStatus(200);

        // 1. Check autocomplete input and placeholders
        $response->assertSee('id="analisis_karyawan_search"', false);
        $response->assertSee('placeholder="Ketik nama karyawan atau NIK..."', false);
        $response->assertSee('Pilih Kompetensi');
        $response->assertSee('Pilih Tingkat Prioritas');
        $response->assertSee('Pilih Program Pelatihan');
        $response->assertDontSee('-- Pilih Standar Kompetensi --');
        $response->assertDontSee('-- Pilih Program Katalog (Opsional) --');
        $response->assertDontSee('id="analisis_karyawan_feedback"', false);
        $response->assertDontSee('btn-batal-pilih');

        // 2. Validation fails without required fields
        $invalidSubmit = $this->post('/sdm/analisis-kebutuhan', [
            'karyawan_id' => '',
            'kompetensi_id' => '',
            'prioritas' => '',
            'kesenjangan' => '',
        ]);
        $invalidSubmit->assertSessionHasErrors(['karyawan_id', 'kompetensi_id', 'prioritas', 'kesenjangan']);

        // 3. Valid submission saves TNA
        $karyawan = Karyawan::first();
        $kompetensi = Kompetensi::first();
        $validSubmit = $this->post('/sdm/analisis-kebutuhan', [
            'karyawan_id' => $karyawan->id,
            'kompetensi_id' => $kompetensi->id,
            'prioritas' => 'tinggi',
            'kesenjangan' => 'Kesenjangan uji TNA oleh Antigravity',
            'rekomendasi' => 'Ikuti diklat sertifikasi',
        ]);
        $validSubmit->assertSessionHas('success');
    }

    /**
     * Test HC Pusat dashboard filter dropdown defaults and functionality.
     */
    public function test_hc_pusat_dashboard_filter_dropdown_defaults_and_filtering(): void
    {
        $hcPusat = User::where('email', 'hcpusat@sucofindo.co.id')->first();
        $this->actingAs($hcPusat);

        // 1. Initial dashboard visit without filter parameters
        $response = $this->get('/dashboard');
        $response->assertStatus(200);

        // Required default placeholder texts
        $response->assertSee('Filter Monitoring &amp; Evaluasi Pelatihan Nasional', false);
        $response->assertSee('<option value="">Pilih Unit Kerja / Divisi</option>', false);
        $response->assertSee('<option value="">Pilih Kategori Pelatihan</option>', false);
        $response->assertSee('<option value="">Pilih Tahun</option>', false);

        // Old placeholders must not appear
        $response->assertDontSee('-- Seluruh Unit Kerja --');
        $response->assertDontSee('-- Seluruh Kategori --');
        $response->assertDontSee('Tahun Berjalan');

        // All database options are present
        $unit = Karyawan::whereNotNull('unit_kerja')->value('unit_kerja');
        if ($unit) {
            $response->assertSee('<option value="'.e($unit).'"', false);
            $response->assertSee(e($unit), false);
        }
        $kategori = KategoriPelatihan::where('aktif', true)->first();
        if ($kategori) {
            $response->assertSee('<option value="'.$kategori->id.'"', false);
            $response->assertSee(e($kategori->nama), false);
        }
        $response->assertSee('2026');

        // 2. Applying filter with chosen Unit Kerja, Kategori, and Periode
        $kategoriId = $kategori ? $kategori->id : 1;
        $filteredResponse = $this->get('/dashboard?unit_kerja='.urlencode($unit ?? '').'&kategori_id='.$kategoriId.'&periode=2026');
        $filteredResponse->assertStatus(200);
        $filteredResponse->assertSee('selected');
        $filteredResponse->assertSee('Reset Filter');
    }

    /**
     * Test Welcome Page renders with official PT SUCOFINDO branding, copy, and navigation.
     */
    public function test_welcome_page_renders_with_sucofindo_branding_and_navigation(): void
    {
        // 1. Guest visits root URL '/'
        $response = $this->get('/');
        $response->assertStatus(200);

        // Required Brand and Identity
        $response->assertSee('images/sucofindo-logo.png');
        $response->assertSee('Platform Pelatihan dan');
        $response->assertSee('Pengembangan SDM');
        $response->assertSee('PT SUCOFINDO (Persero)');
        $response->assertSee('Platform terintegrasi untuk mendukung pengelolaan pelatihan, pengembangan kompetensi, evaluasi, sertifikasi, serta perencanaan pengembangan sumber daya manusia PT SUCOFINDO.');
        $response->assertSee('Masuk / Login');
        $response->assertSee(route('login'));
        $response->assertSee('&copy; 2026 PT SUCOFINDO (Persero). Hak Cipta Dilindungi Undang-Undang.', false);
        $response->assertSee('Poppins');

        // Header navbar should not contain login button
        $response->assertDontSee('btn-nav-login');

        // 2. Authenticated user visiting '/' also sees welcome page with dashboard option
        $user = User::where('email', 'admin@sucofindo.co.id')->first();
        $this->actingAs($user);
        $authResponse = $this->get('/');
        $authResponse->assertStatus(200);
        $authResponse->assertSee('Buka Dashboard');
    }
}
