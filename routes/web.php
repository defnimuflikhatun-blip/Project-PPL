<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelatihanController;
use App\Http\Controllers\PengembanganSdmController;
use App\Http\Controllers\PersetujuanController;
use App\Http\Controllers\PesertaPresensiController;
use Illuminate\Support\Facades\Route;

// Welcome Page (Halaman Sambutan) sebagai root route
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Route langsung untuk pratinjau Welcome Page
Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome.page');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::get('/quick-login/{role}', [AuthController::class, 'quickLogin'])->name('quick-login');

// Area Terproteksi (Login Diperlukan)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // 1. Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 2. Modul Pelatihan
    Route::prefix('pelatihan')->name('pelatihan.')->group(function () {
        Route::get('/katalog', [PelatihanController::class, 'katalog'])->name('katalog');
        Route::get('/detail/{pelatihan}', [PelatihanController::class, 'detail'])->name('detail');
        Route::get('/jadwal', [PelatihanController::class, 'jadwalIndex'])->name('jadwal.index');

        // CRUD Pelatihan (Admin & HC/HR)
        Route::middleware('role:admin,hc')->group(function () {
            Route::post('/store', [PelatihanController::class, 'storePelatihan'])->name('store');
            Route::put('/update/{pelatihan}', [PelatihanController::class, 'updatePelatihan'])->name('update');
            Route::delete('/destroy/{pelatihan}', [PelatihanController::class, 'destroyPelatihan'])->name('destroy');
        });

        // Pengajuan Pelatihan (PTT Proyek, HC, HC Pusat)
        Route::get('/pengajuan', [PelatihanController::class, 'pengajuanIndex'])->name('pengajuan.index');
        Route::middleware('role:ppt_proyek,hc,hc_pusat')->group(function () {
            Route::get('/pengajuan/buat', [PelatihanController::class, 'pengajuanCreate'])->name('pengajuan.create');
            Route::post('/pengajuan', [PelatihanController::class, 'pengajuanStore'])->name('pengajuan.store');
        });

        // Persetujuan Pelatihan (KHUSUS HC dan HC Pusat - Admin TIDAK memiliki hak approve/reject)
        Route::middleware('role:hc,hc_pusat')->group(function () {
            Route::get('/persetujuan', [PersetujuanController::class, 'index'])->name('persetujuan.index');
            Route::post('/persetujuan/{pengajuan}', [PersetujuanController::class, 'proses'])->name('persetujuan.proses');
        });

        // Peserta & Presensi
        Route::get('/peserta', [PesertaPresensiController::class, 'pesertaIndex'])->name('peserta.index');
        Route::get('/presensi', [PesertaPresensiController::class, 'presensiIndex'])->name('presensi.index');
        Route::post('/presensi', [PesertaPresensiController::class, 'presensiStore'])->name('presensi.store')
            ->middleware('role:hc');

        // Hasil Pelatihan, Evaluasi & Sertifikat
        Route::get('/hasil', [PesertaPresensiController::class, 'hasilIndex'])->name('hasil.index');
        Route::post('/hasil', [PesertaPresensiController::class, 'hasilStore'])->name('hasil.store')
            ->middleware('role:hc');
        // Pengisian Evaluasi Mandiri oleh Peserta / PTT Proyek
        Route::post('/evaluasi/{hasil}', [PesertaPresensiController::class, 'evaluasiStore'])->name('evaluasi.store');
        Route::get('/sertifikat/{hasil}', [PesertaPresensiController::class, 'sertifikatShow'])->name('sertifikat.show');
    });

    // 3. Modul Pengembangan SDM
    Route::prefix('sdm')->name('sdm.')->group(function () {
        Route::get('/ppt-proyek', [PengembanganSdmController::class, 'pptIndex'])->name('ppt.index')
            ->middleware('role:admin,hc,hc_pusat');

        Route::get('/kompetensi', [PengembanganSdmController::class, 'kompetensiIndex'])->name('kompetensi.index');
        Route::post('/kompetensi', [PengembanganSdmController::class, 'kompetensiStore'])->name('kompetensi.store')
            ->middleware('role:hc');

        Route::get('/analisis-kebutuhan', [PengembanganSdmController::class, 'analisisIndex'])->name('analisis.index');
        Route::post('/analisis-kebutuhan', [PengembanganSdmController::class, 'analisisStore'])->name('analisis.store')
            ->middleware('role:hc');

        Route::get('/rencana-pengembangan', [PengembanganSdmController::class, 'rencanaIndex'])->name('rencana.index');
        Route::post('/rencana-pengembangan', [PengembanganSdmController::class, 'rencanaStore'])->name('rencana.store');
        Route::patch('/rencana-pengembangan/{rencana}/progress', [PengembanganSdmController::class, 'rencanaUpdateProgress'])->name('rencana.progress');

        Route::get('/monitoring', [PengembanganSdmController::class, 'monitoringIndex'])->name('monitoring.index');
    });

    // 4. Laporan Pelatihan & Rekapitulasi (Admin, HC Wilayah, HC Pusat - PTT Proyek dilarang)
    Route::prefix('admin')->name('admin.')->middleware('role:admin,hc,hc_pusat')->group(function () {
        Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan');
        Route::get('/laporan/export-excel', [AdminController::class, 'exportLaporanExcel'])->name('laporan.export');
    });

    // 5. Modul Admin & Hak Akses (Khusus Role Admin)
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::patch('/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('users.role');
        Route::get('/roles', [AdminController::class, 'roles'])->name('roles');
        Route::get('/master-data', [AdminController::class, 'masterData'])->name('master-data');
        Route::post('/master-data/kategori', [AdminController::class, 'storeKategori'])->name('master-data.kategori');
        Route::post('/master-data/jenis', [AdminController::class, 'storeJenis'])->name('master-data.jenis');
        Route::post('/master-data/kompetensi', [AdminController::class, 'storeKompetensi'])->name('master-data.kompetensi');
        Route::post('/master-data/instruktur', [AdminController::class, 'storeInstruktur'])->name('master-data.instruktur');
        Route::get('/pengaturan', [AdminController::class, 'pengaturan'])->name('pengaturan');
    });
});
