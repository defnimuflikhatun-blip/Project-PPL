<?php

namespace Database\Seeders;

use App\Models\AnalisisKebutuhan;
use App\Models\HasilPelatihan;
use App\Models\Instruktur;
use App\Models\JadwalPelatihan;
use App\Models\JenisPelatihan;
use App\Models\Karyawan;
use App\Models\KategoriPelatihan;
use App\Models\Kompetensi;
use App\Models\KompetensiKaryawan;
use App\Models\LokasiPelatihan;
use App\Models\Pelatihan;
use App\Models\PengajuanPelatihan;
use App\Models\PersetujuanPelatihan;
use App\Models\PesertaPelatihan;
use App\Models\PresensiPelatihan;
use App\Models\RencanaPengembangan;
use App\Models\Role;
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
        // 1. Roles
        $adminRole = Role::firstOrCreate(
            ['slug' => 'admin'],
            ['name' => 'Admin', 'description' => 'Mengelola seluruh fitur dan konfigurasi sistem']
        );

        $hcRole = Role::firstOrCreate(
            ['slug' => 'hc'],
            ['name' => 'HC/HR', 'description' => 'Mengelola data pegawai dan memverifikasi pengajuan pelatihan']
        );

        $hcPusatRole = Role::firstOrCreate(
            ['slug' => 'hc_pusat'],
            ['name' => 'HC Pusat', 'description' => 'Mengelola pelatihan dan memberikan persetujuan akhir']
        );

        $pptRole = Role::firstOrCreate(
            ['slug' => 'ppt_proyek'],
            ['name' => 'PPT Proyek', 'description' => 'Melihat katalog, mengajukan pelatihan, dan melihat riwayat pelatihan sendiri']
        );

        // 2. Default Users & Karyawan
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@sucofindo.co.id'],
            [
                'name' => 'Administrator Sistem',
                'password' => bcrypt('password'),
                'role_id' => $adminRole->id,
            ]
        );

        $hcUser = User::firstOrCreate(
            ['email' => 'hc@sucofindo.co.id'],
            [
                'name' => 'Staff HC Wilayah',
                'password' => bcrypt('password'),
                'role_id' => $hcRole->id,
            ]
        );

        $hcPusatUser = User::firstOrCreate(
            ['email' => 'hcpusat@sucofindo.co.id'],
            [
                'name' => 'Kepala HC Pusat',
                'password' => bcrypt('password'),
                'role_id' => $hcPusatRole->id,
            ]
        );

        $pptUser = User::firstOrCreate(
            ['email' => 'ppt@sucofindo.co.id'],
            [
                'name' => 'PTT Proyek',
                'password' => bcrypt('password'),
                'role_id' => $pptRole->id,
            ]
        );

        // Karyawan PPT Proyek
        $karyawanPPT = Karyawan::firstOrCreate(
            ['nomor_induk' => 'SCF-2024-001'],
            [
                'user_id' => $pptUser->id,
                'nama' => 'Bambang Irawan, S.T.',
                'jabatan' => 'Project Lead Inspector',
                'unit_kerja' => 'Divisi Inspeksi Migas & Energi',
                'email' => 'ppt@sucofindo.co.id',
                'kontak' => '081234567890',
                'aktif' => true,
            ]
        );

        // Additional Sample Karyawan
        Karyawan::firstOrCreate(
            ['nomor_induk' => 'SCF-2024-002'],
            [
                'user_id' => null,
                'nama' => 'Dwi Lestari, S.Si.',
                'jabatan' => 'Laboratorium Analyst',
                'unit_kerja' => 'Laboratorium Lingkungan & Kimia',
                'email' => 'dwi.lestari@sucofindo.co.id',
                'kontak' => '081234567891',
                'aktif' => true,
            ]
        );

        Karyawan::firstOrCreate(
            ['nomor_induk' => 'SCF-2024-003'],
            [
                'user_id' => null,
                'nama' => 'Rahmat Hidayat, M.T.',
                'jabatan' => 'Lead Auditor ISO',
                'unit_kerja' => 'SBU Sertifikasi & Audit',
                'email' => 'rahmat.hidayat@sucofindo.co.id',
                'kontak' => '081234567892',
                'aktif' => true,
            ]
        );

        // 3. Kategori Pelatihan
        $katTeknis = KategoriPelatihan::firstOrCreate(
            ['slug' => 'sertifikasi-teknis-inspeksi'],
            ['nama' => 'Sertifikasi Teknis & Inspeksi', 'deskripsi' => 'Pelatihan sertifikasi teknis penunjang tugas pengujian dan inspeksi sucofindo', 'aktif' => true]
        );
        $katK3 = KategoriPelatihan::firstOrCreate(
            ['slug' => 'k3-lingkungan-qhse'],
            ['nama' => 'K3, Lingkungan & QHSE', 'deskripsi' => 'Standar keselamatan, kesehatan kerja, mutu dan lingkungan', 'aktif' => true]
        );
        $katManajerial = KategoriPelatihan::firstOrCreate(
            ['slug' => 'manajemen-kepemimpinan'],
            ['nama' => 'Manajemen & Kepemimpinan', 'deskripsi' => 'Pengembangan kemampuan manajemen proyek dan kepemimpinan', 'aktif' => true]
        );

        // 4. Jenis Pelatihan
        $jenisInternal = JenisPelatihan::firstOrCreate(
            ['slug' => 'internal-in-house'],
            ['nama' => 'In-House Sucofindo Academy', 'deskripsi' => 'Diselenggarakan secara internal oleh Tim Ahli Sucofindo', 'aktif' => true]
        );
        $jenisEksternal = JenisPelatihan::firstOrCreate(
            ['slug' => 'eksternal-resmi'],
            ['nama' => 'Lembaga Sertifikasi Eksternal', 'deskripsi' => 'Diselenggarakan oleh badan sertifikasi nasional/internasional', 'aktif' => true]
        );
        $jenisOnline = JenisPelatihan::firstOrCreate(
            ['slug' => 'blended-e-learning'],
            ['nama' => 'Blended / E-Learning', 'deskripsi' => 'Metode pembelajaran daring kombinasi tatap muka', 'aktif' => true]
        );

        // 5. Instruktur
        $instruktur1 = Instruktur::firstOrCreate(
            ['email' => 'hendra.wijaya@sucofindo.co.id'],
            [
                'nama' => 'Ir. Hendra Wijaya, IPM.',
                'kontak' => '08119876543',
                'instansi' => 'Sucofindo Learning Center',
                'keahlian' => 'NDT Level III, Pressure Vessel Inspection, Welding Inspection',
            ]
        );
        $instruktur2 = Instruktur::firstOrCreate(
            ['email' => 'siti.nurhaliza@qhse-expert.org'],
            [
                'nama' => 'Dr. Siti Rahmawati, S.K.M., M.KKK',
                'kontak' => '08129876543',
                'instansi' => 'Asosiasi Ahli K3 Indonesia',
                'keahlian' => 'SMK3, ISO 45001, CSMS, Investigasi Insiden',
            ]
        );

        // 6. Lokasi Pelatihan
        $lokasi1 = LokasiPelatihan::firstOrCreate(
            ['nama' => 'Graha Sucofindo - Training Room A Lt. 3'],
            [
                'alamat' => 'Jl. Raya Pasar Minggu Kav. 34, Pancoran',
                'kota' => 'Jakarta Selatan',
                'kapasitas' => 30,
            ]
        );
        $lokasi2 = LokasiPelatihan::firstOrCreate(
            ['nama' => 'Balai Diklat Sucofindo Cibitung'],
            [
                'alamat' => 'Kawasan Industri MM2100, Cibitung',
                'kota' => 'Bekasi',
                'kapasitas' => 50,
            ]
        );

        // 7. Kompetensi
        $kompNDT = Kompetensi::firstOrCreate(
            ['kode' => 'KMP-NDT-01'],
            ['nama' => 'Non-Destructive Testing (NDT) Ultrasonic & Radiography', 'deskripsi' => 'Pengujian material tanpa merusak struktur objek inspeksi']
        );
        $kompK3 = Kompetensi::firstOrCreate(
            ['kode' => 'KMP-K3-01'],
            ['nama' => 'Ahli K3 Umum & Spesialis Migas', 'deskripsi' => 'Penerapan standar keselamatan kerja area resiko tinggi']
        );
        $kompISO = Kompetensi::firstOrCreate(
            ['kode' => 'KMP-ISO-01'],
            ['nama' => 'Lead Auditor ISO 9001 & ISO 17020', 'deskripsi' => 'Audit sistem manajemen mutu dan persyaratan lembaga inspeksi']
        );

        // 8. Pelatihan & Jadwal
        $pelatihan1 = Pelatihan::firstOrCreate(
            ['kode' => 'TRN-NDT-2026'],
            [
                'nama' => 'Sertifikasi Non-Destructive Testing Level II (UT & RT)',
                'kategori_pelatihan_id' => $katTeknis->id,
                'jenis_pelatihan_id' => $jenisInternal->id,
                'deskripsi' => 'Pelatihan lanjutan teknik pengujian tidak merusak metode Ultrasonic Testing dan Radiographic Testing untuk personel inspeksi proyek.',
                'tujuan' => 'Peserta kompeten melakukan pengujian, interpretasi data cacat lasan, dan pembuatan laporan inspeksi resmi.',
                'durasi_jam' => 40,
                'status' => 'aktif',
            ]
        );

        $pelatihan2 = Pelatihan::firstOrCreate(
            ['kode' => 'TRN-K3-2026'],
            [
                'nama' => 'Sertifikasi Ahli K3 Spesialis Pengawasan Fasilitas Migas',
                'kategori_pelatihan_id' => $katK3->id,
                'jenis_pelatihan_id' => $jenisEksternal->id,
                'deskripsi' => 'Pelatihan K3 industri hulu-hilir migas berstandar ESDM dan Kemnaker.',
                'tujuan' => 'Meningkatkan kesiapsiagaan K3 di proyek eksplorasi dan transmisi gas.',
                'durasi_jam' => 32,
                'status' => 'aktif',
            ]
        );

        $jadwal1 = JadwalPelatihan::firstOrCreate(
            ['pelatihan_id' => $pelatihan1->id, 'mulai_pada' => now()->addDays(7)->setTime(8, 30)],
            [
                'instruktur_id' => $instruktur1->id,
                'lokasi_pelatihan_id' => $lokasi2->id,
                'selesai_pada' => now()->addDays(12)->setTime(16, 30),
                'kuota' => 20,
                'metode' => 'tatap_muka',
                'status' => 'terjadwal',
            ]
        );

        $jadwal2 = JadwalPelatihan::firstOrCreate(
            ['pelatihan_id' => $pelatihan2->id, 'mulai_pada' => now()->addDays(15)->setTime(9, 0)],
            [
                'instruktur_id' => $instruktur2->id,
                'lokasi_pelatihan_id' => $lokasi1->id,
                'selesai_pada' => now()->addDays(19)->setTime(17, 0),
                'kuota' => 25,
                'metode' => 'tatap_muka',
                'status' => 'terjadwal',
            ]
        );

        // 9. Sample Pengajuan Pelatihan (Flow PPT -> HC Wilayah -> HC Pusat)
        $pengajuan1 = PengajuanPelatihan::firstOrCreate(
            ['jadwal_pelatihan_id' => $jadwal1->id, 'karyawan_id' => $karyawanPPT->id],
            [
                'status' => 'disetujui_pusat',
                'alasan' => 'Dibutuhkan untuk penugasan proyek inspeksi pipa gas Blok Rokan 2026.',
                'catatan' => 'Telah dikoordinasikan dengan Project Manager.',
            ]
        );

        PersetujuanPelatihan::firstOrCreate(
            ['pengajuan_pelatihan_id' => $pengajuan1->id, 'tahap' => 'verifikasi_hc'],
            [
                'user_id' => $hcUser->id,
                'aksi' => 'disetujui',
                'catatan' => 'Persyaratan administratif lengkap dan sesuai matriks kompetensi.',
            ]
        );

        PersetujuanPelatihan::firstOrCreate(
            ['pengajuan_pelatihan_id' => $pengajuan1->id, 'tahap' => 'persetujuan_hc_pusat'],
            [
                'user_id' => $hcPusatUser->id,
                'aksi' => 'disetujui',
                'catatan' => 'Alokasi anggaran disetujui. Peserta dapat didaftarkan.',
            ]
        );

        $peserta1 = PesertaPelatihan::firstOrCreate(
            ['pengajuan_pelatihan_id' => $pengajuan1->id],
            ['status' => 'terdaftar', 'terdaftar_pada' => now()]
        );

        // Presensi Sample
        PresensiPelatihan::firstOrCreate(
            ['peserta_pelatihan_id' => $peserta1->id, 'tanggal' => now()->toDateString()],
            ['status' => 'hadir', 'waktu_masuk' => '08:15', 'catatan' => 'Tepat waktu']
        );

        // Hasil Pelatihan Sample
        HasilPelatihan::firstOrCreate(
            ['peserta_pelatihan_id' => $peserta1->id],
            [
                'nilai' => 92.50,
                'status_kelulusan' => 'lulus',
                'nomor_sertifikat' => 'CERT/SCF/2026/NDT-0042',
                'sertifikat_diterbitkan_pada' => now(),
                'evaluasi' => 'Peserta menunjukkan penguasaan teori dan praktek pengujian kalibrasi probe ultrasonic dengan sangat baik.',
            ]
        );

        // 10. Sample Pengembangan SDM (Kompetensi, Analisis Kebutuhan, Rencana Pengembangan)
        KompetensiKaryawan::firstOrCreate(
            ['karyawan_id' => $karyawanPPT->id, 'kompetensi_id' => $kompNDT->id],
            ['tingkat_saat_ini' => 3, 'tingkat_dibutuhkan' => 4, 'dinilai_pada' => now()->subMonths(1)]
        );

        AnalisisKebutuhan::firstOrCreate(
            ['karyawan_id' => $karyawanPPT->id, 'kompetensi_id' => $kompNDT->id],
            [
                'pelatihan_id' => $pelatihan1->id,
                'dibuat_oleh' => $hcUser->id,
                'prioritas' => 'tinggi',
                'status' => 'proses',
                'kesenjangan' => 'Gap tingkat keahlian 1 level pada teknik pengujian phased array ultrasonic.',
                'rekomendasi' => 'Mengikuti sertifikasi lanjutan NDT Level II berstandar ASNT.',
            ]
        );

        RencanaPengembangan::firstOrCreate(
            ['karyawan_id' => $karyawanPPT->id, 'kompetensi_id' => $kompNDT->id],
            [
                'pelatihan_id' => $pelatihan1->id,
                'target_kompetensi' => 'Memperoleh Sertifikasi Lisensi ASNT NDT Level II UT/RT',
                'mulai_pada' => now()->addDays(7),
                'target_selesai_pada' => now()->addMonths(1),
                'progres' => 60,
                'status' => 'berjalan',
                'catatan' => 'Tahap pelatihan teori selesai, persiapan evaluasi praktek.',
            ]
        );
        // 11. Additional Realistic Trainings & Master Data
        $katManajerial = KategoriPelatihan::where('slug', 'manajemen-kepemimpinan')->first();

        $pelatihan3 = Pelatihan::firstOrCreate(
            ['kode' => 'TRN-RISK-2026'],
            [
                'nama' => 'Manajemen Risiko Operasional & Investigasi Insiden Inspeksi',
                'kategori_pelatihan_id' => $katManajerial ? $katManajerial->id : $katTeknis->id,
                'jenis_pelatihan_id' => $jenisInternal->id,
                'deskripsi' => 'Pengendalian risiko operasional, audit kepatuhan ISO 31000, serta metodologi investigasi insiden lapangan.',
                'tujuan' => 'Meningkatkan kepatuhan zero accident dan kapabilitas root-cause analysis.',
                'durasi_jam' => 24,
                'status' => 'aktif',
            ]
        );

        $pelatihan4 = Pelatihan::firstOrCreate(
            ['kode' => 'TRN-LAB-2026'],
            [
                'nama' => 'Pengujian Emisi Gas Buang & Baku Mutu Udara Berstandar SNI',
                'kategori_pelatihan_id' => $katK3->id,
                'jenis_pelatihan_id' => $jenisEksternal->id,
                'deskripsi' => 'Pelatihan teknik sampling isokinetik, kalibrasi gas analyzer, dan verifikasi baku mutu lingkungan.',
                'tujuan' => 'Mempersiapkan personel analis laboratorium terakreditasi KAN ISO 17025.',
                'durasi_jam' => 36,
                'status' => 'aktif',
            ]
        );

        // Additional Karyawans
        $karyawan4 = Karyawan::firstOrCreate(
            ['nomor_induk' => 'SCF-2024-004'],
            [
                'user_id' => null,
                'nama' => 'Ahmad Fauzi, S.T.',
                'jabatan' => 'Senior Field Inspector',
                'unit_kerja' => 'Divisi Inspeksi Migas & Energi',
                'email' => 'ahmad.fauzi@sucofindo.co.id',
                'kontak' => '081234567893',
                'aktif' => true,
            ]
        );

        $karyawan5 = Karyawan::firstOrCreate(
            ['nomor_induk' => 'SCF-2024-005'],
            [
                'user_id' => null,
                'nama' => 'Ratna Sari, S.Tr.KL',
                'jabatan' => 'Environmental Officer',
                'unit_kerja' => 'Laboratorium Lingkungan & Kimia',
                'email' => 'ratna.sari@sucofindo.co.id',
                'kontak' => '081234567894',
                'aktif' => true,
            ]
        );

        $karyawan6 = Karyawan::firstOrCreate(
            ['nomor_induk' => 'SCF-2024-006'],
            [
                'user_id' => null,
                'nama' => 'Hendri Kurniawan, S.E.',
                'jabatan' => 'QHSE Coordinator',
                'unit_kerja' => 'SBU Sertifikasi & Audit',
                'email' => 'hendri.kurniawan@sucofindo.co.id',
                'kontak' => '081234567895',
                'aktif' => true,
            ]
        );

        // Schedules in different states:
        // Jadwal 3: Sedang Berjalan (Berjalan saat ini)
        $jadwalBerjalan = JadwalPelatihan::firstOrCreate(
            ['pelatihan_id' => $pelatihan3->id, 'mulai_pada' => now()->subDays(2)->setTime(8, 0)],
            [
                'instruktur_id' => $instruktur2->id,
                'lokasi_pelatihan_id' => $lokasi1->id,
                'selesai_pada' => now()->addDays(2)->setTime(16, 0),
                'kuota' => 18,
                'metode' => 'tatap_muka',
                'status' => 'berjalan',
            ]
        );

        // Jadwal 4: Selesai di Bulan Lalu (Completed)
        $jadwalSelesai = JadwalPelatihan::firstOrCreate(
            ['pelatihan_id' => $pelatihan4->id, 'mulai_pada' => now()->subMonths(1)->setTime(9, 0)],
            [
                'instruktur_id' => $instruktur1->id,
                'lokasi_pelatihan_id' => $lokasi2->id,
                'selesai_pada' => now()->subMonths(1)->addDays(4)->setTime(17, 0),
                'kuota' => 15,
                'metode' => 'tatap_muka',
                'status' => 'selesai',
            ]
        );

        // Additional Pengajuans
        // Case A: Menunggu Verifikasi HC (Status diajukan)
        $pengajuanMenungguHC = PengajuanPelatihan::firstOrCreate(
            ['jadwal_pelatihan_id' => $jadwal2->id, 'karyawan_id' => $karyawan4->id],
            [
                'status' => 'diajukan',
                'alasan' => 'Peningkatan kompetensi pengawasan K3 di rig pengeboran Lepas Pantai Natuna.',
                'catatan' => 'Direkomendasikan oleh Superintendent HSE.',
            ]
        );

        // Case B: Menunggu Persetujuan HC Pusat (Status diverifikasi_hc)
        $pengajuanMenungguPusat = PengajuanPelatihan::firstOrCreate(
            ['jadwal_pelatihan_id' => $jadwal1->id, 'karyawan_id' => $karyawan5->id],
            [
                'status' => 'diverifikasi_hc',
                'alasan' => 'Dibutuhkan untuk kalibrasi sertifikasi instrumen laboratorium lapangan.',
                'catatan' => 'Verifikasi HC Wilayah telah disetujui, alokasi kuota siap.',
            ]
        );

        PersetujuanPelatihan::firstOrCreate(
            ['pengajuan_pelatihan_id' => $pengajuanMenungguPusat->id, 'tahap' => 'verifikasi_hc'],
            [
                'user_id' => $hcUser->id,
                'aksi' => 'disetujui',
                'catatan' => 'Data persyaratan personil valid dan memenuhi kualifikasi dasar.',
            ]
        );

        // Case C: Ditolak HC (Status ditolak_hc)
        $pengajuanDitolak = PengajuanPelatihan::firstOrCreate(
            ['jadwal_pelatihan_id' => $jadwal2->id, 'karyawan_id' => $karyawan6->id],
            [
                'status' => 'ditolak_hc',
                'alasan' => 'Pengajuan pelatihan audit K3 eksternal.',
                'catatan' => 'Jadwal berbenturan dengan agenda audit internal nasional.',
            ]
        );

        PersetujuanPelatihan::firstOrCreate(
            ['pengajuan_pelatihan_id' => $pengajuanDitolak->id, 'tahap' => 'verifikasi_hc'],
            [
                'user_id' => $hcUser->id,
                'aksi' => 'ditolak',
                'catatan' => 'Disarankan untuk mendaftar pada batch kuartal berikutnya.',
            ]
        );

        // Case D: Peserta pada jadwal berjalan
        $pengajuanBerjalan = PengajuanPelatihan::firstOrCreate(
            ['jadwal_pelatihan_id' => $jadwalBerjalan->id, 'karyawan_id' => $karyawanPPT->id],
            [
                'status' => 'disetujui_pusat',
                'alasan' => 'Kewajiban refresher manajemen risiko proyek tahun 2026.',
                'catatan' => 'Disetujui untuk pelatihan berjalan.',
            ]
        );

        $pesertaBerjalan = PesertaPelatihan::firstOrCreate(
            ['pengajuan_pelatihan_id' => $pengajuanBerjalan->id],
            ['status' => 'terdaftar', 'terdaftar_pada' => now()->subDays(3)]
        );

        PresensiPelatihan::firstOrCreate(
            ['peserta_pelatihan_id' => $pesertaBerjalan->id, 'tanggal' => now()->toDateString()],
            ['status' => 'hadir', 'waktu_masuk' => '08:05', 'catatan' => 'Hadir sesi tatap muka']
        );

        // Case E: Peserta pada jadwal selesai (dengan hasil kelulusan)
        $pengajuanSelesai = PengajuanPelatihan::firstOrCreate(
            ['jadwal_pelatihan_id' => $jadwalSelesai->id, 'karyawan_id' => $karyawan5->id],
            [
                'status' => 'disetujui_pusat',
                'alasan' => 'Sertifikasi analis baku mutu udara.',
                'catatan' => 'Telah selesai dengan evaluasi kelulusan.',
            ]
        );

        $pesertaSelesai = PesertaPelatihan::firstOrCreate(
            ['pengajuan_pelatihan_id' => $pengajuanSelesai->id],
            ['status' => 'terdaftar', 'terdaftar_pada' => now()->subMonths(1)->subDays(5)]
        );

        HasilPelatihan::firstOrCreate(
            ['peserta_pelatihan_id' => $pesertaSelesai->id],
            [
                'nilai' => 88.00,
                'status_kelulusan' => 'lulus',
                'nomor_sertifikat' => 'CERT/SCF/2026/LAB-0019',
                'sertifikat_diterbitkan_pada' => now()->subMonths(1)->addDays(5),
                'evaluasi' => 'Kemampuan pengoperasian instrumen gas analyzer sangat baik dan presisi.',
            ]
        );

        // Additional Kompetensi & Analisis Kebutuhan
        KompetensiKaryawan::firstOrCreate(
            ['karyawan_id' => $karyawan4->id, 'kompetensi_id' => $kompK3->id],
            ['tingkat_saat_ini' => 2, 'tingkat_dibutuhkan' => 4, 'dinilai_pada' => now()->subMonths(2)]
        );

        KompetensiKaryawan::firstOrCreate(
            ['karyawan_id' => $karyawan5->id, 'kompetensi_id' => $kompISO->id],
            ['tingkat_saat_ini' => 3, 'tingkat_dibutuhkan' => 4, 'dinilai_pada' => now()->subMonths(1)]
        );

        AnalisisKebutuhan::firstOrCreate(
            ['karyawan_id' => $karyawan4->id, 'kompetensi_id' => $kompK3->id],
            [
                'pelatihan_id' => $pelatihan2->id,
                'dibuat_oleh' => $hcUser->id,
                'prioritas' => 'tinggi',
                'status' => 'proses',
                'kesenjangan' => 'Perlu sertifikasi pengawasan keselamatan migas Kemnaker/ESDM.',
                'rekomendasi' => 'Wajib mengikuti program Sertifikasi K3 Spesialis Migas.',
            ]
        );

        AnalisisKebutuhan::firstOrCreate(
            ['karyawan_id' => $karyawan6->id, 'kompetensi_id' => $kompISO->id],
            [
                'pelatihan_id' => $pelatihan3->id,
                'dibuat_oleh' => $hcUser->id,
                'prioritas' => 'sedang',
                'status' => 'teridentifikasi',
                'kesenjangan' => 'Perlu pemahaman audit investigasi kepatuhan terintegrasi.',
                'rekomendasi' => 'Ikuti pelatihan Manajemen Risiko Operasional.',
            ]
        );

        // Rencana Pengembangan tambahan
        RencanaPengembangan::firstOrCreate(
            ['karyawan_id' => $karyawan4->id, 'kompetensi_id' => $kompK3->id],
            [
                'pelatihan_id' => $pelatihan2->id,
                'target_kompetensi' => 'Sertifikasi Ahli K3 Spesialis Fasilitas Migas',
                'mulai_pada' => now()->addDays(15),
                'target_selesai_pada' => now()->addMonths(2),
                'progres' => 30,
                'status' => 'berjalan',
                'catatan' => 'Pendaftaran jadwal gelombang 2.',
            ]
        );

        RencanaPengembangan::firstOrCreate(
            ['karyawan_id' => $karyawan5->id, 'kompetensi_id' => $kompISO->id],
            [
                'pelatihan_id' => $pelatihan4->id,
                'target_kompetensi' => 'Sertifikasi ISO 17025 Analis Laboratorium',
                'mulai_pada' => now()->subMonths(1),
                'target_selesai_pada' => now()->subDays(5),
                'progres' => 100,
                'status' => 'selesai',
                'catatan' => 'Telah lulus sertifikasi dengan nilai 88.00.',
            ]
        );
    }
}
