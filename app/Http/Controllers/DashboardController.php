<?php

namespace App\Http\Controllers;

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
use App\Models\RencanaPengembangan;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman utama dashboard dengan statistik real-time dari database
     * yang otomatis beradaptasi secara dinamis sesuai role pengguna yang sedang login.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $roleSlug = $user->role?->slug ?? 'user';

        $data = match ($roleSlug) {
            'ppt_proyek' => $this->getPttProyekDashboardData($user, $request),
            'hc' => $this->getHcDashboardData($user, $request),
            'hc_pusat' => $this->getHcPusatDashboardData($user, $request),
            'admin' => $this->getAdminDashboardData($user, $request),
            default => $this->getDefaultDashboardData($user, $request),
        };

        return view('dashboard', array_merge([
            'currentUser' => $user,
            'roleSlug' => $roleSlug,
        ], $data));
    }

    /**
     * Dashboard Data untuk Role: PTT Proyek
     * Fokus: Pelatihan yang tersedia, pengajuan pribadi, jadwal terdekat,
     * progress IDP pribadi, riwayat keikutsertaan, dan daftar sertifikat resmi.
     */
    protected function getPttProyekDashboardData(User $user, Request $request): array
    {
        $karyawan = $user->karyawan;
        $karyawanId = $karyawan?->id;

        // 1. Jumlah pelatihan yang tersedia dan masih dapat didaftarkan
        // (Pelatihan aktif yang memiliki jadwal masa depan dengan status terjadwal)
        $pelatihanTersediaCount = Pelatihan::where('status', 'aktif')
            ->whereHas('jadwalPelatihan', function ($q) {
                $q->where('status', 'terjadwal')
                    ->where('mulai_pada', '>=', now());
            })
            ->count();

        // 2. Jumlah pengajuan pelatihan milik pengguna yang login
        $pengajuanSayaCount = $karyawanId
            ? PengajuanPelatihan::where('karyawan_id', $karyawanId)->count()
            : 0;

        // 3. Jumlah pengajuan yang menunggu persetujuan (diajukan / diverifikasi_hc)
        $menungguPersetujuanCount = $karyawanId
            ? PengajuanPelatihan::where('karyawan_id', $karyawanId)
                ->whereIn('status', ['diajukan', 'diverifikasi_hc'])
                ->count()
            : 0;

        // 4. Jumlah pelatihan yang sedang diikuti
        $sedangDiikutiCount = $karyawanId
            ? PesertaPelatihan::whereHas('pengajuanPelatihan', function ($q) use ($karyawanId) {
                $q->where('karyawan_id', $karyawanId)
                    ->whereHas('jadwalPelatihan', function ($jq) {
                        $jq->where('status', 'berjalan')
                            ->orWhere(function ($sub) {
                                $sub->where('mulai_pada', '<=', now())
                                    ->where('selesai_pada', '>=', now());
                            });
                    });
            })->count()
            : 0;

        // 5. Jadwal pelatihan terdekat (yang tersedia untuk didaftarkan atau sedang diikuti)
        $jadwalTerdekat = JadwalPelatihan::with(['pelatihan.kategori', 'pelatihan.jenis', 'instruktur', 'lokasi'])
            ->withCount('pengajuanPelatihan')
            ->where('mulai_pada', '>=', now()->subDays(2))
            ->orderBy('mulai_pada', 'asc')
            ->take(4)
            ->get();

        // 6. Progress pengembangan kompetensi pribadi (IDP & Matriks)
        $rencanaPengembangan = $karyawanId
            ? RencanaPengembangan::with(['kompetensi', 'pelatihan'])
                ->where('karyawan_id', $karyawanId)
                ->latest()
                ->take(4)
                ->get()
            : collect();

        $rataRataProgresIdp = $karyawanId
            ? round((float) RencanaPengembangan::where('karyawan_id', $karyawanId)->avg('progres') ?? 0)
            : 0;

        $kompetensiPribadi = $karyawanId
            ? KompetensiKaryawan::with('kompetensi')
                ->where('karyawan_id', $karyawanId)
                ->get()
            : collect();

        // 7. Riwayat pelatihan yang pernah diikuti
        $riwayatPelatihan = $karyawanId
            ? PesertaPelatihan::with([
                'pengajuanPelatihan.jadwalPelatihan.pelatihan.kategori',
                'pengajuanPelatihan.jadwalPelatihan.instruktur',
                'hasil',
            ])
                ->whereHas('pengajuanPelatihan', function ($q) use ($karyawanId) {
                    $q->where('karyawan_id', $karyawanId);
                })
                ->latest('terdaftar_pada')
                ->take(5)
                ->get()
            : collect();

        // 8. Daftar sertifikat yang sudah diperoleh
        $sertifikatList = $karyawanId
            ? HasilPelatihan::with([
                'pesertaPelatihan.pengajuanPelatihan.jadwalPelatihan.pelatihan.kategori',
                'pesertaPelatihan.pengajuanPelatihan.jadwalPelatihan.instruktur',
            ])
                ->whereHas('pesertaPelatihan.pengajuanPelatihan', function ($q) use ($karyawanId) {
                    $q->where('karyawan_id', $karyawanId);
                })
                ->whereNotNull('nomor_sertifikat')
                ->where('status_kelulusan', 'lulus')
                ->latest('sertifikat_diterbitkan_pada')
                ->take(4)
                ->get()
            : collect();

        // 8b. Total sertifikat resmi yang telah diterbitkan untuk karyawan login
        $totalSertifikatSaya = $karyawanId
            ? HasilPelatihan::whereHas('pesertaPelatihan.pengajuanPelatihan', function ($q) use ($karyawanId) {
                $q->where('karyawan_id', $karyawanId);
            })
                ->whereNotNull('nomor_sertifikat')
                ->where('status_kelulusan', 'lulus')
                ->count()
            : 0;

        // Tabel Aktivitas Terbaru Pengajuan Pribadi
        $aktivitasTerbaru = $karyawanId
            ? PengajuanPelatihan::with([
                'jadwalPelatihan.pelatihan',
                'jadwalPelatihan.instruktur',
                'peserta.hasil',
            ])
                ->where('karyawan_id', $karyawanId)
                ->latest()
                ->take(5)
                ->get()
            : collect();

        return compact(
            'karyawan',
            'pelatihanTersediaCount',
            'pengajuanSayaCount',
            'menungguPersetujuanCount',
            'sedangDiikutiCount',
            'totalSertifikatSaya',
            'jadwalTerdekat',
            'rencanaPengembangan',
            'rataRataProgresIdp',
            'kompetensiPribadi',
            'riwayatPelatihan',
            'sertifikatList',
            'aktivitasTerbaru'
        );
    }

    /**
     * Dashboard Data untuk Role: HC / HR (Operasional)
     * Fokus: Verifikasi pengajuan, data peserta, pelatihan berjalan vs selesai,
     * kompetensi yang perlu dikembangkan, chart tren bulanan & status pengajuan.
     */
    protected function getHcDashboardData(User $user, Request $request): array
    {
        // 1. Jumlah pengajuan pelatihan total
        $totalPengajuan = PengajuanPelatihan::count();

        // 2. Jumlah peserta terdaftar
        $totalPeserta = PesertaPelatihan::count();

        // 3. Jumlah pelatihan yang sedang berjalan
        $pelatihanBerjalanCount = JadwalPelatihan::where('status', 'berjalan')
            ->orWhere(function ($q) {
                $q->where('mulai_pada', '<=', now())
                    ->where('selesai_pada', '>=', now());
            })
            ->count();

        // 4. Jumlah pelatihan yang telah selesai
        $pelatihanSelesaiCount = JadwalPelatihan::where('status', 'selesai')
            ->orWhere('selesai_pada', '<', now())
            ->count();

        // 5. Jumlah pengajuan yang menunggu verifikasi (Tahap 1 HC)
        $menungguVerifikasiHcCount = PengajuanPelatihan::where('status', 'diajukan')->count();

        // 6. Daftar kompetensi yang perlu dikembangkan (Kesenjangan / TNA)
        $kompetensiPerluDikembangkan = AnalisisKebutuhan::with(['karyawan', 'kompetensi', 'pelatihan'])
            ->whereIn('prioritas', ['tinggi', 'sedang'])
            ->latest()
            ->take(5)
            ->get();

        // 7. Statistik perkembangan kompetensi karyawan
        $totalKaryawan = Karyawan::where('aktif', true)->count();
        $totalIdpAktif = RencanaPengembangan::where('status', 'berjalan')->count();
        $totalIdpSelesai = RencanaPengembangan::where('status', 'selesai')->count();
        $rataRataProgresIdp = round((float) RencanaPengembangan::avg('progres') ?? 0);

        // 8. Jadwal pelatihan terdekat
        $jadwalTerdekat = JadwalPelatihan::with(['pelatihan.kategori', 'instruktur', 'lokasi'])
            ->withCount('pengajuanPelatihan')
            ->where('mulai_pada', '>=', now())
            ->orderBy('mulai_pada', 'asc')
            ->take(5)
            ->get();

        // Grafik 1: Jumlah peserta pelatihan per bulan (6 bulan terakhir)
        $pesertaData = PesertaPelatihan::select('terdaftar_pada')->get();
        $monthlyCounts = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $key = $month->translatedFormat('M Y');
            $count = $pesertaData->filter(function ($item) use ($month) {
                $d = Carbon::parse($item->terdaftar_pada);

                return $d->year === $month->year && $d->month === $month->month;
            })->count();
            $monthlyCounts[$key] = $count;
        }
        $chartPesertaBulanLabels = array_keys($monthlyCounts);
        $chartPesertaBulanCounts = array_values($monthlyCounts);

        // Grafik 2: Perbandingan pelatihan berjalan, selesai, terjadwal
        $totalJadwal = JadwalPelatihan::count();
        $pelatihanTerjadwalCount = JadwalPelatihan::where('status', 'terjadwal')
            ->where('mulai_pada', '>', now())
            ->count();
        $chartPelatihanStatusLabels = ['Sedang Berjalan', 'Telah Selesai', 'Mendatang / Terjadwal'];
        $chartPelatihanStatusCounts = [$pelatihanBerjalanCount, $pelatihanSelesaiCount, $pelatihanTerjadwalCount];

        // Grafik 3: Status pengajuan pelatihan
        $statusCounts = PengajuanPelatihan::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
        $chartPengajuanLabels = ['Diajukan (Menunggu HC)', 'Diverifikasi HC (Menunggu Pusat)', 'Disetujui Pusat', 'Ditolak'];
        $chartPengajuanCounts = [
            $statusCounts['diajukan'] ?? 0,
            $statusCounts['diverifikasi_hc'] ?? 0,
            $statusCounts['disetujui_pusat'] ?? 0,
            ($statusCounts['ditolak_hc'] ?? 0) + ($statusCounts['ditolak_pusat'] ?? 0),
        ];

        // Grafik 4: Sebaran Kategori Pelatihan
        $kategoriList = KategoriPelatihan::withCount('pelatihan')->get();
        $chartKategoriLabels = $kategoriList->pluck('nama')->toArray();
        $chartKategoriCounts = $kategoriList->pluck('pelatihan_count')->toArray();

        // Tabel Pengajuan Terbaru dengan Aksi Cepat
        $pengajuanTerbaru = PengajuanPelatihan::with([
            'jadwalPelatihan.pelatihan.kategori',
            'karyawan',
            'persetujuan.user',
        ])
            ->latest()
            ->take(6)
            ->get();

        return compact(
            'totalPengajuan',
            'totalPeserta',
            'totalJadwal',
            'pelatihanTerjadwalCount',
            'pelatihanBerjalanCount',
            'pelatihanSelesaiCount',
            'menungguVerifikasiHcCount',
            'kompetensiPerluDikembangkan',
            'totalKaryawan',
            'totalIdpAktif',
            'totalIdpSelesai',
            'rataRataProgresIdp',
            'jadwalTerdekat',
            'chartPesertaBulanLabels',
            'chartPesertaBulanCounts',
            'chartPelatihanStatusLabels',
            'chartPelatihanStatusCounts',
            'chartPengajuanLabels',
            'chartPengajuanCounts',
            'chartKategoriLabels',
            'chartKategoriCounts',
            'pengajuanTerbaru'
        );
    }

    /**
     * Dashboard Data untuk Role: HC Pusat
     * Fokus: Evaluasi program nasional, persetujuan akhir, statistik kelulusan,
     * rekap kesenjangan kompetensi antar unit, filter komprehensif, dan status modul anggaran.
     */
    protected function getHcPusatDashboardData(User $user, Request $request): array
    {
        // Parameter Filter
        $unitKerja = $request->query('unit_kerja');
        $periode = $request->query('periode');
        $kategoriId = $request->query('kategori_id');
        $filterStatus = $request->query('status');

        // Daftar unit kerja, kategori & tahun untuk form filter
        $listUnitKerja = Karyawan::select('unit_kerja')
            ->whereNotNull('unit_kerja')
            ->distinct()
            ->pluck('unit_kerja');
        $listKategori = KategoriPelatihan::where('aktif', true)->get();
        $listTahun = JadwalPelatihan::whereNotNull('mulai_pada')
            ->selectRaw('DISTINCT YEAR(mulai_pada) as tahun')
            ->pluck('tahun')
            ->merge(
                PengajuanPelatihan::selectRaw('DISTINCT YEAR(created_at) as tahun')->pluck('tahun')
            )
            ->merge([date('Y'), (int) date('Y') - 1])
            ->unique()
            ->filter()
            ->sortDesc()
            ->values();

        // 1. Total Program Pelatihan
        $totalProgramPelatihan = Pelatihan::when($kategoriId, fn ($q) => $q->where('kategori_pelatihan_id', $kategoriId))->count();

        // 2. Total Peserta dari seluruh unit (dengan filter unit jika dipilih)
        $pesertaQuery = PesertaPelatihan::query();
        if ($unitKerja) {
            $pesertaQuery->whereHas('pengajuanPelatihan.karyawan', fn ($q) => $q->where('unit_kerja', $unitKerja));
        }
        if ($kategoriId) {
            $pesertaQuery->whereHas('pengajuanPelatihan.jadwalPelatihan.pelatihan', fn ($q) => $q->where('kategori_pelatihan_id', $kategoriId));
        }
        if ($periode) {
            $pesertaQuery->where(function ($q) use ($periode) {
                $q->whereHas('pengajuanPelatihan.jadwalPelatihan', fn ($jq) => $jq->whereYear('mulai_pada', $periode))
                    ->orWhereYear('created_at', $periode);
            });
        }
        $totalPeserta = $pesertaQuery->count();

        // 3. Pengajuan yang menunggu persetujuan pusat (status: diverifikasi_hc)
        $pengajuanMenungguPusatQuery = PengajuanPelatihan::where('status', 'diverifikasi_hc');
        if ($unitKerja) {
            $pengajuanMenungguPusatQuery->whereHas('karyawan', fn ($q) => $q->where('unit_kerja', $unitKerja));
        }
        if ($kategoriId) {
            $pengajuanMenungguPusatQuery->whereHas('jadwalPelatihan.pelatihan', fn ($q) => $q->where('kategori_pelatihan_id', $kategoriId));
        }
        if ($periode) {
            $pengajuanMenungguPusatQuery->where(function ($q) use ($periode) {
                $q->whereYear('created_at', $periode)
                    ->orWhereHas('jadwalPelatihan', fn ($jq) => $jq->whereYear('mulai_pada', $periode));
            });
        }
        $menungguPersetujuanPusatCount = $pengajuanMenungguPusatQuery->count();

        // 4 & 5. Pelatihan Berjalan & Selesai
        $pelatihanBerjalanCount = JadwalPelatihan::where('status', 'berjalan')
            ->orWhere(function ($q) {
                $q->where('mulai_pada', '<=', now())
                    ->where('selesai_pada', '>=', now());
            })
            ->count();

        $pelatihanSelesaiCount = JadwalPelatihan::where('status', 'selesai')
            ->orWhere('selesai_pada', '<', now())
            ->count();

        // 6. Statistik Kelulusan Peserta
        $totalLulus = HasilPelatihan::where('status_kelulusan', 'lulus')->count();
        $totalTidakLulus = HasilPelatihan::where('status_kelulusan', 'tidak_lulus')->count();
        $totalBelumDievaluasi = PesertaPelatihan::whereDoesntHave('hasil')->count();

        // 7. Rekap Kebutuhan & Kesenjangan Kompetensi
        $kesenjanganTinggi = AnalisisKebutuhan::where('prioritas', 'tinggi')->count();
        $kesenjanganSedang = AnalisisKebutuhan::where('prioritas', 'sedang')->count();
        $kesenjanganRendah = AnalisisKebutuhan::where('prioritas', 'rendah')->count();
        $rekapKesenjangan = AnalisisKebutuhan::with(['karyawan', 'kompetensi', 'pelatihan'])
            ->latest()
            ->take(5)
            ->get();

        // 8. Anggaran Pelatihan: Data informatif transparan (tidak membuat angka palsu)
        $anggaranTersedia = false;
        $anggaranKeterangan = 'Modul Finansial & Anggaran Pelatihan belum dikonfigurasi dalam sistem. Integrasi database anggaran (SAP ERP) dalam tahap koordinasi.';

        // 9. Grafik Pelatihan & Peserta Berdasarkan Unit Kerja
        $unitDistribution = [];
        foreach ($listUnitKerja as $unit) {
            $count = PesertaPelatihan::whereHas('pengajuanPelatihan.karyawan', function ($q) use ($unit) {
                $q->where('unit_kerja', $unit);
            })->count();
            $unitDistribution[$unit] = $count;
        }
        $chartUnitLabels = array_keys($unitDistribution);
        $chartUnitCounts = array_values($unitDistribution);

        // Grafik Kelulusan
        $chartKelulusanLabels = ['Lulus Sertifikasi', 'Belum Dievaluasi', 'Tidak Lulus'];
        $chartKelulusanCounts = [$totalLulus, $totalBelumDievaluasi, $totalTidakLulus];

        // Daftar Pengajuan Menunggu Persetujuan Pusat (dengan filter)
        $antreanPusatQuery = PengajuanPelatihan::with([
            'jadwalPelatihan.pelatihan.kategori',
            'jadwalPelatihan.lokasi',
            'karyawan',
            'persetujuan.user',
        ])
            ->where('status', 'diverifikasi_hc');

        if ($unitKerja) {
            $antreanPusatQuery->whereHas('karyawan', fn ($q) => $q->where('unit_kerja', $unitKerja));
        }
        if ($kategoriId) {
            $antreanPusatQuery->whereHas('jadwalPelatihan.pelatihan', fn ($q) => $q->where('kategori_pelatihan_id', $kategoriId));
        }
        if ($periode) {
            $antreanPusatQuery->where(function ($q) use ($periode) {
                $q->whereYear('created_at', $periode)
                    ->orWhereHas('jadwalPelatihan', fn ($jq) => $jq->whereYear('mulai_pada', $periode));
            });
        }

        $antreanPersetujuanPusat = $antreanPusatQuery->latest()->take(6)->get();

        $totalUnitKerja = $listUnitKerja->count();
        $totalPelatihanAktif = Pelatihan::where('status', 'aktif')->count();

        return compact(
            'unitKerja',
            'periode',
            'kategoriId',
            'filterStatus',
            'listUnitKerja',
            'listKategori',
            'listTahun',
            'totalProgramPelatihan',
            'totalPelatihanAktif',
            'totalPeserta',
            'totalUnitKerja',
            'menungguPersetujuanPusatCount',
            'pelatihanBerjalanCount',
            'pelatihanSelesaiCount',
            'totalLulus',
            'totalTidakLulus',
            'totalBelumDievaluasi',
            'kesenjanganTinggi',
            'kesenjanganSedang',
            'kesenjanganRendah',
            'rekapKesenjangan',
            'anggaranTersedia',
            'anggaranKeterangan',
            'chartUnitLabels',
            'chartUnitCounts',
            'chartKelulusanLabels',
            'chartKelulusanCounts',
            'antreanPersetujuanPusat'
        );
    }

    /**
     * Dashboard Data untuk Role: Admin
     * Fokus: Tata kelola akun, distribusi role, data master, kesehatan sistem,
     * log audit aktivitas terbaru, dan akses cepat konfigurasi tanpa hak approval bisnis.
     */
    protected function getAdminDashboardData(User $user, Request $request): array
    {
        // 1. Total Pengguna Terdaftar
        $totalUsers = User::count();

        // 2. Jumlah Pengguna Berdasarkan Role
        $roleList = Role::withCount('users')->get();
        $chartRoleLabels = $roleList->pluck('name')->toArray();
        $chartRoleCounts = $roleList->pluck('users_count')->toArray();

        // 3. Total Data Karyawan
        $totalKaryawan = Karyawan::count();
        $totalKaryawanAktif = Karyawan::where('aktif', true)->count();

        // 4. Total Program Pelatihan
        $totalPelatihan = Pelatihan::count();
        $totalPelatihanAktif = Pelatihan::where('status', 'aktif')->count();

        // 5. Total Pengajuan Pelatihan
        $totalPengajuan = PengajuanPelatihan::count();

        // 6. Ringkasan Aktivitas Terbaru (Log Audit Sistem)
        $persetujuanLogs = PersetujuanPelatihan::with(['user', 'pengajuanPelatihan.karyawan', 'pengajuanPelatihan.jadwalPelatihan.pelatihan'])
            ->latest()
            ->take(6)
            ->get();

        $userTerbaru = User::with('role')->latest()->take(4)->get();

        // 7. Status Data Utama Sistem (System Health Status)
        $masterDataCounts = [
            'kategori' => KategoriPelatihan::count(),
            'jenis' => JenisPelatihan::count(),
            'instruktur' => Instruktur::count(),
            'lokasi' => LokasiPelatihan::count(),
            'kompetensi' => Kompetensi::count(),
        ];
        $totalMasterData = array_sum($masterDataCounts);
        $totalKategori = $masterDataCounts['kategori'];
        $totalKompetensi = $masterDataCounts['kompetensi'];

        return compact(
            'totalUsers',
            'roleList',
            'chartRoleLabels',
            'chartRoleCounts',
            'totalKaryawan',
            'totalKaryawanAktif',
            'totalPelatihan',
            'totalPelatihanAktif',
            'totalPengajuan',
            'persetujuanLogs',
            'userTerbaru',
            'masterDataCounts',
            'totalMasterData',
            'totalKategori',
            'totalKompetensi'
        );
    }

    /**
     * Fallback Dashboard Data
     */
    protected function getDefaultDashboardData(User $user, Request $request): array
    {
        return [
            'totalPelatihan' => Pelatihan::count(),
            'totalJadwal' => JadwalPelatihan::count(),
            'totalPengajuan' => PengajuanPelatihan::count(),
        ];
    }
}
