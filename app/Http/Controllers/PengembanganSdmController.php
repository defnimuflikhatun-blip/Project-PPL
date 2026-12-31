<?php

namespace App\Http\Controllers;

use App\Models\AnalisisKebutuhan;
use App\Models\Karyawan;
use App\Models\Kompetensi;
use App\Models\KompetensiKaryawan;
use App\Models\Pelatihan;
use App\Models\RencanaPengembangan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PengembanganSdmController extends Controller
{
    /**
     * Menu Pengembangan SDM: Data PPT Proyek & Karyawan.
     */
    public function pptIndex(Request $request): View|string
    {
        $query = Karyawan::with(['user.role', 'pengajuanPelatihan', 'kompetensi.kompetensi', 'rencanaPengembangan']);

        if ($request->filled('q')) {
            $search = trim((string) $request->q);
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nomor_induk', 'like', "%{$search}%")
                    ->orWhere('unit_kerja', 'like', "%{$search}%")
                    ->orWhere('jabatan', 'like', "%{$search}%");
            });
        }

        $karyawans = $query->paginate(10)->withQueryString();

        if ($request->ajax()) {
            return view('sdm.partials.ppt-table', compact('karyawans'))->render();
        }

        return view('sdm.ppt-index', compact('karyawans'));
    }

    /**
     * Menu Pengembangan SDM: Matriks Kompetensi Karyawan.
     */
    public function kompetensiIndex(Request $request): View
    {
        $user = Auth::user();
        $query = KompetensiKaryawan::with(['karyawan', 'kompetensi']);

        // Untuk akun PTT Proyek, tampilkan kompetensi milik peserta yang sedang login, bukan seluruh data karyawan
        if ($user->isPPTProyek()) {
            if ($user->karyawan) {
                $query->where('karyawan_id', $user->karyawan->id);
            } else {
                $query->whereRaw('1 = 0');
            }
        } elseif ($request->filled('karyawan_id')) {
            $query->where('karyawan_id', $request->karyawan_id);
        }

        // Pencarian otomatis berdasarkan nama karyawan dan bidang kompetensi
        if ($request->filled('q')) {
            $search = trim($request->q);
            $query->where(function ($q) use ($search) {
                $q->whereHas('karyawan', function ($qk) use ($search) {
                    $qk->where('nama', 'like', "%{$search}%")
                        ->orWhere('nomor_induk', 'like', "%{$search}%");
                })->orWhereHas('kompetensi', function ($qc) use ($search) {
                    $qc->where('nama', 'like', "%{$search}%")
                        ->orWhere('kode', 'like', "%{$search}%");
                });
            });
        }

        $kompetensiKaryawans = $query->paginate(10)->withQueryString();

        if ($request->ajax()) {
            return view('sdm.partials.kompetensi-table', compact('kompetensiKaryawans'));
        }

        $allKaryawans = Karyawan::where('aktif', true)->orderBy('nama')->get();
        $allKompetensis = Kompetensi::orderBy('nama')->get();
        $karyawanListJson = $allKaryawans->map(function ($k) {
            return [
                'id' => $k->id,
                'nama' => $k->nama,
                'nomor_induk' => $k->nomor_induk,
                'unit_kerja' => $k->unit_kerja ?? '-',
                'jabatan' => $k->jabatan ?? '-',
            ];
        })->values();

        return view('sdm.kompetensi-index', compact('kompetensiKaryawans', 'allKaryawans', 'allKompetensis', 'karyawanListJson'));
    }

    /**
     * Simpan / Perbarui Pemetaan Kompetensi Karyawan.
     */
    public function kompetensiStore(Request $request): RedirectResponse
    {
        $request->validate([
            'karyawan_id' => ['required', 'exists:karyawan,id'],
            'kompetensi_id' => ['required', 'exists:kompetensi,id'],
            'tingkat_saat_ini' => ['required', 'integer', 'min:1', 'max:5'],
            'tingkat_dibutuhkan' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        KompetensiKaryawan::updateOrCreate(
            [
                'karyawan_id' => $request->karyawan_id,
                'kompetensi_id' => $request->kompetensi_id,
            ],
            [
                'tingkat_saat_ini' => $request->tingkat_saat_ini,
                'tingkat_dibutuhkan' => $request->tingkat_dibutuhkan,
                'dinilai_pada' => now(),
            ]
        );

        return back()->with('success', 'Data tingkat kompetensi karyawan berhasil disimpan!');
    }

    /**
     * Menu Pengembangan SDM: Analisis Kebutuhan Pelatihan (TNA).
     */
    public function analisisIndex(Request $request): View|string
    {
        $user = Auth::user();
        $query = AnalisisKebutuhan::with(['karyawan', 'kompetensi', 'pelatihan', 'pembuat']);

        if ($user->isPPTProyek()) {
            if ($user->karyawan) {
                $query->where('karyawan_id', $user->karyawan->id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($request->filled('prioritas')) {
            $query->where('prioritas', $request->prioritas);
        }

        if ($request->filled('search') || $request->filled('q')) {
            $search = trim((string) ($request->search ?? $request->q));
            $query->where(function ($q) use ($search) {
                $q->whereHas('karyawan', function ($qk) use ($search) {
                    $qk->where('nama', 'like', "%{$search}%")
                        ->orWhere('nomor_induk', 'like', "%{$search}%");
                })
                    ->orWhereHas('kompetensi', function ($qcmp) use ($search) {
                        $qcmp->where('nama', 'like', "%{$search}%")
                            ->orWhere('kode', 'like', "%{$search}%");
                    })
                    ->orWhereHas('pelatihan', function ($qp) use ($search) {
                        $qp->where('nama', 'like', "%{$search}%")
                            ->orWhere('kode', 'like', "%{$search}%");
                    })
                    ->orWhere('prioritas', 'like', "%{$search}%")
                    ->orWhere('kesenjangan', 'like', "%{$search}%")
                    ->orWhere('rekomendasi', 'like', "%{$search}%");
            });
        }

        $analisisList = $query->latest()->paginate(10)->withQueryString();

        if ($request->ajax()) {
            return view('sdm.partials.analisis-table', compact('analisisList'))->render();
        }

        $allKaryawans = Karyawan::where('aktif', true)->orderBy('nama')->get();
        $allKompetensis = Kompetensi::orderBy('nama')->get();
        $allPelatihans = Pelatihan::where('status', 'aktif')->orderBy('nama')->get();
        $karyawanListJson = $allKaryawans->map(function ($k) {
            return [
                'id' => $k->id,
                'nama' => $k->nama,
                'nomor_induk' => $k->nomor_induk,
                'unit_kerja' => $k->unit_kerja ?? '-',
                'jabatan' => $k->jabatan ?? '-',
            ];
        })->values();

        return view('sdm.analisis-index', compact('analisisList', 'allKaryawans', 'allKompetensis', 'allPelatihans', 'karyawanListJson'));
    }

    /**
     * Simpan Analisis Kebutuhan Pelatihan baru.
     */
    public function analisisStore(Request $request): RedirectResponse
    {
        $request->validate([
            'karyawan_id' => ['required', 'exists:karyawan,id'],
            'kompetensi_id' => ['required', 'exists:kompetensi,id'],
            'pelatihan_id' => ['nullable', 'exists:pelatihan,id'],
            'prioritas' => ['required', 'in:rendah,sedang,tinggi'],
            'kesenjangan' => ['required', 'string', 'max:1000'],
            'rekomendasi' => ['nullable', 'string', 'max:1000'],
        ]);

        AnalisisKebutuhan::create([
            'karyawan_id' => $request->karyawan_id,
            'kompetensi_id' => $request->kompetensi_id,
            'pelatihan_id' => $request->pelatihan_id,
            'dibuat_oleh' => Auth::id(),
            'prioritas' => $request->prioritas,
            'status' => 'teridentifikasi',
            'kesenjangan' => $request->kesenjangan,
            'rekomendasi' => $request->rekomendasi,
        ]);

        return back()->with('success', 'Analisis Kebutuhan Pelatihan berhasil ditambahkan.');
    }

    /**
     * Menu Pengembangan SDM: Rencana Pengembangan (Individual Development Plan - IDP).
     */
    public function rencanaIndex(Request $request): View
    {
        $user = Auth::user();
        $query = RencanaPengembangan::with(['karyawan', 'kompetensi', 'pelatihan']);

        if ($user->isPPTProyek() && $user->karyawan) {
            $query->where('karyawan_id', $user->karyawan->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $rencanas = $query->latest()->paginate(10)->withQueryString();
        $allKaryawans = Karyawan::where('aktif', true)->orderBy('nama')->get();
        $allKompetensis = Kompetensi::orderBy('nama')->get();
        $allPelatihans = Pelatihan::where('status', 'aktif')->orderBy('nama')->get();
        $karyawanListJson = $allKaryawans->map(function ($k) {
            return [
                'id' => $k->id,
                'nama' => $k->nama,
                'nomor_induk' => $k->nomor_induk,
                'unit_kerja' => $k->unit_kerja ?? '-',
                'jabatan' => $k->jabatan ?? '-',
            ];
        })->values();

        return view('sdm.rencana-index', compact('rencanas', 'allKaryawans', 'allKompetensis', 'allPelatihans', 'karyawanListJson'));
    }

    /**
     * Simpan Rencana Pengembangan Baru.
     */
    public function rencanaStore(Request $request): RedirectResponse
    {
        $request->validate([
            'karyawan_id' => ['required', 'exists:karyawan,id'],
            'kompetensi_id' => ['required', 'exists:kompetensi,id'],
            'pelatihan_id' => ['nullable', 'exists:pelatihan,id'],
            'target_kompetensi' => ['required', 'string', 'max:255'],
            'mulai_pada' => ['nullable', 'date'],
            'target_selesai_pada' => ['nullable', 'date', 'after_or_equal:mulai_pada'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        RencanaPengembangan::create([
            'karyawan_id' => $request->karyawan_id,
            'kompetensi_id' => $request->kompetensi_id,
            'pelatihan_id' => $request->pelatihan_id,
            'target_kompetensi' => $request->target_kompetensi,
            'mulai_pada' => $request->mulai_pada,
            'target_selesai_pada' => $request->target_selesai_pada,
            'progres' => 0,
            'status' => 'direncanakan',
            'catatan' => $request->catatan,
        ]);

        return back()->with('success', 'Rencana Pengembangan Karyawan berhasil dibuat.');
    }

    /**
     * Update Progres Rencana Pengembangan SDM.
     */
    public function rencanaUpdateProgress(Request $request, RencanaPengembangan $rencana): RedirectResponse
    {
        $request->validate([
            'progres' => ['required', 'integer', 'min:0', 'max:100'],
            'status' => ['required', 'in:direncanakan,berjalan,selesai,ditunda'],
        ]);

        $rencana->update([
            'progres' => $request->progres,
            'status' => $request->status,
        ]);

        return back()->with('success', "Progres rencana {$rencana->target_kompetensi} berhasil diperbarui.");
    }

    /**
     * Menu Pengembangan SDM: Monitoring & Evaluasi.
     */
    public function monitoringIndex(): View
    {
        $user = Auth::user();
        $isPPT = $user->isPPTProyek();
        $karyawanId = $user->karyawan?->id;

        $karyawanCount = Karyawan::count();
        $kompetensiCount = Kompetensi::count();
        $totalRencana = RencanaPengembangan::count();
        $rencanaSelesai = RencanaPengembangan::where('status', 'selesai')->count();
        $rencanaBerjalan = RencanaPengembangan::where('status', 'berjalan')->count();
        $totalTna = AnalisisKebutuhan::count();

        $recentDevelopment = RencanaPengembangan::with(['karyawan', 'kompetensi', 'pelatihan'])
            ->latest()
            ->take(8)
            ->get();

        return view('sdm.monitoring-index', compact(
            'karyawanCount',
            'kompetensiCount',
            'totalRencana',
            'rencanaSelesai',
            'rencanaBerjalan',
            'totalTna',
            'recentDevelopment',
            'isPPT'
        ));
    }
}
