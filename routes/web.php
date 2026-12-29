<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AnggotaDashboardController;
use App\Http\Controllers\BuktiIzinController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HariLiburController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PengaturanAnggotaController;
use App\Http\Controllers\PerizinanController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\Sekretaris\SekretarisController;
use App\Http\Controllers\SettingsController;
use App\Livewire\PengajuanIzin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Fallback penyajian bukti izin untuk shared hosting tanpa symlink public/storage.
Route::get('/bukti-izin/{filename}', [BuktiIzinController::class, 'show'])
    ->where('filename', '[^/]+')
    ->name('bukti-izin.show');

Route::get('/storage/bukti-izin/{filename}', [BuktiIzinController::class, 'show'])
    ->where('filename', '[^/]+')
    ->name('storage.bukti-izin.show');

Route::middleware(['auth', 'verified'])->group(function () {
    // QR Code dirender langsung dari kolom qr_svg di database (tanpa file public/qr-codes).
    Route::get('/qr-code/{anggota}', [AnggotaDashboardController::class, 'showQr'])->name('qr-code.show');
    Route::get('/qr-code/{anggota}/download', [AnggotaDashboardController::class, 'downloadMemberQr'])->name('qr-code.download');

    // Admin & Petugas
    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi');
        Route::post('/jadwal/{id}/tutup', [AbsensiController::class, 'closeManual'])->name('jadwal.tutup');
        Route::get('/data-anggota', [AnggotaController::class, 'index'])->name('anggota.index');
        Route::get('/data-anggota/export', [AnggotaController::class, 'export'])->name('anggota.export');
        Route::get('/perizinan', [PerizinanController::class, 'index'])->name('perizinan.index');
        Route::get('/hari-libur', [HariLiburController::class, 'index'])->name('hari-libur.index');
        Route::get('/rekap', [RekapController::class, 'index'])->name('rekap.index');
        Route::get('/rekap/export', [RekapController::class, 'export'])->name('rekap.export');
    });

    // Khusus Admin
    Route::middleware('role:admin')->group(function () {
        Route::get('/petugas', [PetugasController::class, 'index'])->name('petugas.index');
        Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
    });

    // Modul Sekretaris (Admin & Sekretaris)
    Route::middleware('role:admin,sekretaris')->prefix('sekretaris')->name('sekretaris.')->group(function () {
        Route::get('/', [SekretarisController::class, 'index'])->name('index');

        Route::post('/surat-masuk', [SekretarisController::class, 'storeIncoming'])->name('surat-masuk.store');
        Route::post('/surat-masuk/{suratMasuk}', [SekretarisController::class, 'updateIncoming'])->name('surat-masuk.update');
        Route::delete('/surat-masuk/{suratMasuk}', [SekretarisController::class, 'destroyIncoming'])->name('surat-masuk.destroy');

        Route::post('/surat-keluar', [SekretarisController::class, 'storeOutgoing'])->name('surat-keluar.store');
        Route::post('/surat-keluar/{suratKeluar}', [SekretarisController::class, 'updateOutgoing'])->name('surat-keluar.update');
        Route::delete('/surat-keluar/{suratKeluar}', [SekretarisController::class, 'destroyOutgoing'])->name('surat-keluar.destroy');

        Route::post('/arsip', [SekretarisController::class, 'storeArchive'])->name('arsip.store');
        Route::post('/arsip/{notulensiArsip}', [SekretarisController::class, 'updateArchive'])->name('arsip.update');
        Route::delete('/arsip/{notulensiArsip}', [SekretarisController::class, 'destroyArchive'])->name('arsip.destroy');

        Route::get('/generator-surat', [SekretarisController::class, 'generatorSurat'])->name('generator-surat');

        // Dipindahkan ke Sekretaris (Full Akses)
        Route::get('/data-anggota', [AnggotaController::class, 'index'])->name('anggota.index');
        Route::get('/data-anggota/export', [AnggotaController::class, 'export'])->name('anggota.export');
        Route::get('/data-anggota/{anggota}/download-foto', [AnggotaController::class, 'downloadFoto'])->name('anggota.foto.download');
        Route::get('/data-anggota/{anggota}/dokumen/{jenis}/lihat', [AnggotaController::class, 'previewDokumen'])->name('anggota.dokumen.preview');
        Route::get('/data-anggota/{anggota}/dokumen/{jenis}/download', [AnggotaController::class, 'downloadDokumen'])->name('anggota.dokumen.download');
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    });

    // Khusus Anggota
    Route::middleware('role:anggota')->group(function () {
        Route::get('/dashboard-anggota', [AnggotaDashboardController::class, 'index'])->name('anggota.dashboard');
        Route::get('/dashboard-anggota/download-qr', [AnggotaDashboardController::class, 'downloadQR'])->name('anggota.download.qr');
        Route::get('/anggota/izin', PengajuanIzin::class)->name('anggota.izin');
        Route::get('/pengaturan-anggota', [PengaturanAnggotaController::class, 'index'])->name('anggota.pengaturan');
        Route::patch('/pengaturan-anggota/password', [PengaturanAnggotaController::class, 'updatePassword'])->name('anggota.pengaturan.password');
    });

    // Profil (semua role)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';