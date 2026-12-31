<?php

namespace App\Http\Controllers;

use App\Models\PengajuanPelatihan;
use App\Models\PersetujuanPelatihan;
use App\Models\PesertaPelatihan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PersetujuanController extends Controller
{
    /**
     * Tampilkan antrean pengajuan yang membutuhkan persetujuan/verifikasi.
     */
    public function index(Request $request): View|string
    {
        $user = Auth::user();

        $query = PengajuanPelatihan::with([
            'jadwalPelatihan.pelatihan.kategori',
            'jadwalPelatihan.lokasi',
            'karyawan',
            'persetujuan.user',
        ]);

        if ($user->isHC()) {
            // HC/HR Wilayah memverifikasi status 'diajukan'
            $query->whereIn('status', ['diajukan', 'diverifikasi_hc', 'ditolak_hc']);
        } elseif ($user->isHCPusat()) {
            // HC Pusat memberikan approval akhir untuk status 'diverifikasi_hc'
            $query->whereIn('status', ['diverifikasi_hc', 'disetujui_pusat', 'ditolak_pusat']);
        } else {
            abort(403, 'Anda tidak memiliki hak otorisasi pengajuan pelatihan.');
        }

        if ($request->filled('filter_status')) {
            $query->where('status', $request->filter_status);
        }

        if ($request->filled('search') || $request->filled('q')) {
            $search = trim((string) ($request->search ?? $request->q));
            $query->where(function ($q) use ($search) {
                $q->whereHas('karyawan', function ($qk) use ($search) {
                    $qk->where('nama', 'like', "%{$search}%")
                        ->orWhere('nomor_induk', 'like', "%{$search}%")
                        ->orWhere('unit_kerja', 'like', "%{$search}%");
                })
                    ->orWhereHas('jadwalPelatihan.pelatihan', function ($qp) use ($search) {
                        $qp->where('nama', 'like', "%{$search}%")
                            ->orWhere('kode', 'like', "%{$search}%");
                    })
                    ->orWhere('alasan', 'like', "%{$search}%")
                    ->orWhere('catatan', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%");
            });
        }

        $pengajuans = $query->latest()->paginate(10)->withQueryString();

        if ($request->ajax()) {
            return view('pelatihan.partials.persetujuan-table', compact('pengajuans'))->render();
        }

        return view('pelatihan.persetujuan-index', compact('pengajuans'));
    }

    /**
     * Proses verifikasi atau persetujuan pengajuan pelatihan.
     */
    public function proses(Request $request, PengajuanPelatihan $pengajuan): RedirectResponse
    {
        $user = Auth::user();

        // Admin dilarang menyetujui pengajuan pelatihan
        if ($user->isAdmin() && ! $user->isHC() && ! $user->isHCPusat()) {
            abort(403, 'Admin tidak memiliki kewenangan menyetujui atau menolak pengajuan pelatihan.');
        }

        $request->validate([
            'aksi' => ['required', 'in:setuju,tolak'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $aksi = $request->aksi;
        $catatan = $request->catatan;

        DB::transaction(function () use ($pengajuan, $user, $aksi, $catatan) {
            // Case 1: Verifikasi oleh HC/HR Wilayah (Tahap 1)
            if ($pengajuan->status === 'diajukan' && $user->isHC()) {
                $statusAkhir = ($aksi === 'setuju') ? 'diverifikasi_hc' : 'ditolak_hc';

                $pengajuan->update([
                    'status' => $statusAkhir,
                    'catatan' => $catatan,
                ]);

                PersetujuanPelatihan::create([
                    'pengajuan_pelatihan_id' => $pengajuan->id,
                    'user_id' => $user->id,
                    'tahap' => 'verifikasi_hc',
                    'aksi' => ($aksi === 'setuju') ? 'disetujui' : 'ditolak',
                    'catatan' => $catatan,
                ]);
            }
            // Case 2: Persetujuan Akhir oleh HC Pusat (Tahap 2)
            elseif ($pengajuan->status === 'diverifikasi_hc' && $user->isHCPusat()) {
                $statusAkhir = ($aksi === 'setuju') ? 'disetujui_pusat' : 'ditolak_pusat';

                $pengajuan->update([
                    'status' => $statusAkhir,
                    'catatan' => $catatan,
                ]);

                PersetujuanPelatihan::create([
                    'pengajuan_pelatihan_id' => $pengajuan->id,
                    'user_id' => $user->id,
                    'tahap' => 'persetujuan_hc_pusat',
                    'aksi' => ($aksi === 'setuju') ? 'disetujui' : 'ditolak',
                    'catatan' => $catatan,
                ]);

                // Jika disetujui HC Pusat, otomatis daftarkan sebagai Peserta Pelatihan aktif
                if ($aksi === 'setuju') {
                    PesertaPelatihan::firstOrCreate(
                        ['pengajuan_pelatihan_id' => $pengajuan->id],
                        ['status' => 'terdaftar', 'terdaftar_pada' => now()]
                    );
                }
            }
        });

        $aksiText = ($aksi === 'setuju') ? 'disetujui/diverifikasi' : 'ditolak';

        return redirect()->route('pelatihan.persetujuan.index')
            ->with('success', "Pengajuan atas nama {$pengajuan->karyawan->nama} berhasil {$aksiText}.");
    }
}
