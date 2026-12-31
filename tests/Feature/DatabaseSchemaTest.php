<?php

namespace Tests\Feature;

use App\Models\Instruktur;
use App\Models\JenisPelatihan;
use App\Models\KategoriPelatihan;
use App\Models\Kompetensi;
use App\Models\LokasiPelatihan;
use App\Models\Pelatihan;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_migrations_create_domain_tables_without_duplicates(): void
    {
        $tables = [
            'users',
            'password_reset_tokens',
            'sessions',
            'cache',
            'cache_locks',
            'jobs',
            'job_batches',
            'failed_jobs',
            'roles',
            'permissions',
            'permission_role',
            'karyawan',
            'kategori_pelatihan',
            'jenis_pelatihan',
            'instruktur',
            'lokasi_pelatihan',
            'kompetensi',
            'pelatihan',
            'jadwal_pelatihan',
            'pengajuan_pelatihan',
            'persetujuan_pelatihan',
            'peserta_pelatihan',
            'presensi_pelatihan',
            'hasil_pelatihan',
            'kompetensi_karyawan',
            'penilaian_kompetensi',
            'analisis_kebutuhan',
            'rencana_pengembangan',
        ];

        foreach ($tables as $table) {
            $this->assertTrue(Schema::hasTable($table), "Missing database table: {$table}");
        }

        $this->assertTrue(Schema::hasTable('users'));
    }

    public function test_eloquent_relationships_follow_the_training_and_development_workflows(): void
    {
        $role = Role::create([
            'name' => 'HC/HR',
            'slug' => 'hc-hr',
        ]);
        $permission = Permission::create([
            'name' => 'Kelola pengajuan',
            'slug' => 'manage-training-requests',
        ]);
        $role->permissions()->attach($permission);

        $user = User::factory()->create();
        $role->users()->save($user);
        $karyawan = $user->karyawan()->create([
            'nomor_induk' => 'SCF-001',
            'nama' => $user->name,
            'email' => $user->email,
            'unit_kerja' => 'HC',
        ]);

        $kategori = KategoriPelatihan::create([
            'nama' => 'Teknis',
            'slug' => 'teknis',
        ]);
        $jenis = JenisPelatihan::create([
            'nama' => 'Sertifikasi Profesi',
            'slug' => 'sertifikasi-profesi',
        ]);
        $instruktur = Instruktur::create(['nama' => 'Instruktur Uji']);
        $lokasi = LokasiPelatihan::create(['nama' => 'Ruang Pelatihan']);
        $pelatihan = Pelatihan::create([
            'kode' => 'TRN-001',
            'nama' => 'Pelatihan Pengujian',
            'kategori_pelatihan_id' => $kategori->id,
            'jenis_pelatihan_id' => $jenis->id,
        ]);
        $jadwal = $pelatihan->jadwalPelatihan()->create([
            'instruktur_id' => $instruktur->id,
            'lokasi_pelatihan_id' => $lokasi->id,
            'mulai_pada' => '2026-11-01 09:00:00',
            'selesai_pada' => '2026-11-01 17:00:00',
            'kuota' => 20,
        ]);
        $pengajuan = $jadwal->pengajuanPelatihan()->create([
            'karyawan_id' => $karyawan->id,
            'status' => 'disetujui',
        ]);
        $pengajuan->persetujuan()->create([
            'user_id' => $user->id,
            'tahap' => 'hc_pusat',
            'aksi' => 'disetujui',
        ]);
        $peserta = $pengajuan->peserta()->create();
        $peserta->presensi()->create([
            'tanggal' => '2026-11-01',
            'status' => 'hadir',
        ]);
        $peserta->hasil()->create([
            'nilai' => 92.50,
            'status_kelulusan' => 'lulus',
        ]);

        $kompetensi = Kompetensi::create([
            'kode' => 'KOMP-001',
            'nama' => 'Pengujian material',
        ]);
        $karyawan->kompetensi()->create([
            'kompetensi_id' => $kompetensi->id,
            'tingkat_saat_ini' => 2,
            'tingkat_dibutuhkan' => 4,
        ]);
        $karyawan->penilaianKompetensi()->create([
            'kompetensi_id' => $kompetensi->id,
            'penilai_id' => $user->id,
            'tingkat' => 2,
        ]);
        $analisis = $karyawan->analisisKebutuhan()->create([
            'kompetensi_id' => $kompetensi->id,
            'pelatihan_id' => $pelatihan->id,
            'dibuat_oleh' => $user->id,
            'prioritas' => 'tinggi',
        ]);
        $rencana = $karyawan->rencanaPengembangan()->create([
            'kompetensi_id' => $kompetensi->id,
            'pelatihan_id' => $pelatihan->id,
            'target_kompetensi' => 'Tingkat 4',
        ]);

        $this->assertTrue($user->role->is($role));
        $this->assertTrue($role->permissions->sole()->is($permission));
        $this->assertTrue($pengajuan->karyawan->is($karyawan));
        $this->assertTrue($pengajuan->jadwalPelatihan->pelatihan->is($pelatihan));
        $this->assertTrue($pengajuan->persetujuan->sole()->user->is($user));
        $this->assertTrue($peserta->presensi->sole()->pesertaPelatihan->is($peserta));
        $this->assertSame('92.50', $peserta->hasil->nilai);
        $this->assertTrue($analisis->kompetensi->is($kompetensi));
        $this->assertTrue($rencana->pelatihan->is($pelatihan));
    }
}
