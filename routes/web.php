<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes — SIM LPPM Universitas Horizon
|--------------------------------------------------------------------------
*/

// ── Public Routes ───────────────────────────────────────────────────────────
Route::get('/', [\App\Http\Controllers\LandingController::class, 'index'])->name('landing');
Route::get('/e-katalog', [\App\Http\Controllers\LandingController::class, 'eKatalog'])->name('landing.e-katalog');

// ── Auth ──────────────────────────────────────────────────────────────────
Route::get('/login',   [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',  [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── Protected Routes ──────────────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'index'])->name('profile');
    Route::post('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

    // ── Master Data (Admin & Operator Only)
    Route::middleware(['role:ADMIN,OPERATOR'])->prefix('master')->name('master.')->group(function () {
        // Unit Kerja
        Route::resource('unit-kerja', \App\Http\Controllers\UnitKerjaController::class)->except(['show']);
        
        // Dosen
        Route::resource('dosen', \App\Http\Controllers\DosenController::class)->except(['show']);
        // Mahasiswa
        Route::resource('mahasiswa', \App\Http\Controllers\MahasiswaController::class)->except(['show']);
        
        // Skema
        Route::resource('skema', \App\Http\Controllers\SkemaController::class)->except(['show']);
        
        // Tahun Anggaran
        Route::resource('tahun-anggaran', \App\Http\Controllers\TahunAnggaranController::class)->except(['show']);

        // Bidang Fokus
        Route::resource('bidang-fokus', \App\Http\Controllers\BidangFokusController::class)->except(['show']);

        // Rumpun Ilmu
        Route::resource('rumpun-ilmu', \App\Http\Controllers\RumpunIlmuController::class)->except(['show']);
        
        // Pengguna
        Route::post('pengguna/{pengguna}/reset-password', [\App\Http\Controllers\PenggunaController::class, 'resetPassword'])->name('pengguna.reset');
        Route::resource('pengguna', \App\Http\Controllers\PenggunaController::class)->except(['show']);

        // Master Dokumen LPPM
        Route::resource('master-dokumen', \App\Http\Controllers\Admin\MasterDokumenController::class)->except(['show']);
    });
    // ── Admin & Operator Routes ──────────────────────────────────────────────
    Route::middleware(['role:ADMIN,OPERATOR'])->prefix('admin')->name('admin.')->group(function () {
        // CMS Landing Page
        Route::prefix('cms')->name('cms.')->group(function () {
            Route::resource('berita', \App\Http\Controllers\Admin\Cms\BeritaController::class)->except(['show']);
            Route::resource('pengumuman', \App\Http\Controllers\Admin\Cms\PengumumanController::class)->except(['show']);
            Route::resource('carousel', \App\Http\Controllers\Admin\Cms\CarouselController::class)->except(['show']);
            Route::resource('fitur', \App\Http\Controllers\Admin\Cms\FiturUnggulanController::class)->except(['show']);
            Route::resource('e-katalog', \App\Http\Controllers\Admin\Cms\EKatalogController::class)->except(['show']);
            Route::get('pengaturan', [\App\Http\Controllers\Admin\Cms\LandingSettingController::class, 'index'])->name('pengaturan.index');
            Route::post('pengaturan', [\App\Http\Controllers\Admin\Cms\LandingSettingController::class, 'update'])->name('pengaturan.update');
        });
        Route::prefix('penelitian')->name('penelitian.')->group(function () {
            Route::get('proposal', [\App\Http\Controllers\Admin\ProposalAdminController::class, 'index'])->name('proposal.index');
            Route::get('proposal/sla', [\App\Http\Controllers\Admin\ProposalAdminController::class, 'sla'])->name('proposal.sla');
            Route::post('proposal/{id_proposal}/assign-reviewer', [\App\Http\Controllers\Admin\ProposalAdminController::class, 'assignReviewer'])->name('proposal.assign_reviewer');
            Route::post('proposal/{id_proposal}/set-status', [\App\Http\Controllers\Admin\ProposalAdminController::class, 'setStatus'])->name('proposal.set_status');
            
            // Admin Edit Review
            Route::get('proposal/review/{id_penugasan}/edit', [\App\Http\Controllers\Admin\ProposalAdminController::class, 'editReview'])->name('proposal.review.edit');
            Route::post('proposal/review/{id_penugasan}/update', [\App\Http\Controllers\Admin\ProposalAdminController::class, 'updateReview'])->name('proposal.review.update');
        });
    });

    // ── Dosen Routes (Khusus Dosen) ──────────────────────────────────────────
    Route::middleware(['role:DOSEN'])->prefix('dosen')->name('dosen.')->group(function () {
        Route::prefix('penelitian')->name('penelitian.')->group(function () {
            Route::resource('usulan', \App\Http\Controllers\Dosen\ProposalPenelitianController::class)->except([]);
            
            // Sub-routes for Wizard Tabs
            Route::prefix('usulan/{id}')->name('usulan.')->group(function () {
                // Anggota
                Route::post('anggota/dosen', [\App\Http\Controllers\Dosen\ProposalTabController::class, 'storeAnggotaDosen'])->name('anggota.dosen.store');
                Route::delete('anggota/dosen/{id_anggota}', [\App\Http\Controllers\Dosen\ProposalTabController::class, 'destroyAnggotaDosen'])->name('anggota.dosen.destroy');
                Route::post('anggota/mahasiswa', [\App\Http\Controllers\Dosen\ProposalTabController::class, 'storeAnggotaMahasiswa'])->name('anggota.mahasiswa.store');
                Route::delete('anggota/mahasiswa/{id_anggota}', [\App\Http\Controllers\Dosen\ProposalTabController::class, 'destroyAnggotaMahasiswa'])->name('anggota.mahasiswa.destroy');
                
                // Substansi
                Route::put('substansi', [\App\Http\Controllers\Dosen\ProposalTabController::class, 'updateSubstansi'])->name('substansi.update');
                
                // Luaran
                Route::post('luaran', [\App\Http\Controllers\Dosen\ProposalTabController::class, 'storeLuaran'])->name('luaran.store');
                Route::delete('luaran/{id_luaran}', [\App\Http\Controllers\Dosen\ProposalTabController::class, 'destroyLuaran'])->name('luaran.destroy');
                
                // RAB
                Route::post('rab', [\App\Http\Controllers\Dosen\ProposalTabController::class, 'storeRab'])->name('rab.store');
                Route::delete('rab/{id_rab}', [\App\Http\Controllers\Dosen\ProposalTabController::class, 'destroyRab'])->name('rab.destroy');
                
                // Dana Usulan
                Route::post('dana', [\App\Http\Controllers\Dosen\ProposalTabController::class, 'storeDana'])->name('dana.store');
                Route::delete('dana/{id_dana}', [\App\Http\Controllers\Dosen\ProposalTabController::class, 'destroyDana'])->name('dana.destroy');
                
                // Berkas & Submit
                Route::post('berkas', [\App\Http\Controllers\Dosen\ProposalTabController::class, 'storeBerkas'])->name('berkas.store');
                Route::post('submit', [\App\Http\Controllers\Dosen\ProposalTabController::class, 'submitFinal'])->name('submit');

                // Mitra Kerjasama
                Route::post('mitra', [\App\Http\Controllers\Dosen\ProposalTabController::class, 'storeMitra'])->name('mitra.store');
                Route::delete('mitra/{id_mitra}', [\App\Http\Controllers\Dosen\ProposalTabController::class, 'destroyMitra'])->name('mitra.destroy');
            });
        });

        Route::prefix('pengabdian')->name('pengabdian.')->group(function () {
            Route::resource('usulan', \App\Http\Controllers\Dosen\ProposalPengabdianController::class)->except([]);
            
            // Sub-routes for Wizard Tabs
            Route::prefix('usulan/{id}')->name('usulan.')->group(function () {
                // Anggota
                Route::post('anggota/dosen', [\App\Http\Controllers\Dosen\ProposalPengabdianTabController::class, 'storeAnggotaDosen'])->name('anggota.dosen.store');
                Route::delete('anggota/dosen/{id_anggota}', [\App\Http\Controllers\Dosen\ProposalPengabdianTabController::class, 'destroyAnggotaDosen'])->name('anggota.dosen.destroy');
                Route::post('anggota/mahasiswa', [\App\Http\Controllers\Dosen\ProposalPengabdianTabController::class, 'storeAnggotaMahasiswa'])->name('anggota.mahasiswa.store');
                Route::delete('anggota/mahasiswa/{id_anggota}', [\App\Http\Controllers\Dosen\ProposalPengabdianTabController::class, 'destroyAnggotaMahasiswa'])->name('anggota.mahasiswa.destroy');
                
                // Substansi
                Route::put('substansi', [\App\Http\Controllers\Dosen\ProposalPengabdianTabController::class, 'updateSubstansi'])->name('substansi.update');
                
                // Luaran
                Route::post('luaran', [\App\Http\Controllers\Dosen\ProposalPengabdianTabController::class, 'storeLuaran'])->name('luaran.store');
                Route::delete('luaran/{id_luaran}', [\App\Http\Controllers\Dosen\ProposalPengabdianTabController::class, 'destroyLuaran'])->name('luaran.destroy');
                
                // RAB
                Route::post('rab', [\App\Http\Controllers\Dosen\ProposalPengabdianTabController::class, 'storeRab'])->name('rab.store');
                Route::delete('rab/{id_rab}', [\App\Http\Controllers\Dosen\ProposalPengabdianTabController::class, 'destroyRab'])->name('rab.destroy');
                
                // Berkas & Submit
                Route::post('berkas', [\App\Http\Controllers\Dosen\ProposalPengabdianTabController::class, 'storeBerkas'])->name('berkas.store');
                Route::post('submit', [\App\Http\Controllers\Dosen\ProposalPengabdianTabController::class, 'submitFinal'])->name('submit');
            });
        });

        // Modul Pelaksanaan Penelitian (Logbook & Laporan)
        Route::prefix('pelaksanaan')->name('pelaksanaan.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Dosen\PelaksanaanController::class, 'index'])->name('index');
            Route::get('{id_proposal}/logbook', [\App\Http\Controllers\Dosen\PelaksanaanController::class, 'logbook'])->name('logbook');
            Route::post('{id_proposal}/logbook', [\App\Http\Controllers\Dosen\PelaksanaanController::class, 'storeLogbook'])->name('logbook.store');
            Route::delete('{id_proposal}/logbook/{id_catatan}', [\App\Http\Controllers\Dosen\PelaksanaanController::class, 'destroyLogbook'])->name('logbook.destroy');

            Route::get('{id_proposal}/laporan-akhir', [\App\Http\Controllers\Dosen\PelaksanaanController::class, 'laporanAkhir'])->name('laporan-akhir');
            Route::post('{id_proposal}/laporan-akhir', [\App\Http\Controllers\Dosen\PelaksanaanController::class, 'storeLaporanAkhir'])->name('laporan-akhir.store');
        });

        // Modul Pelaksanaan Pengabdian (Logbook & Laporan)
        Route::prefix('pengabdian/pelaksanaan')->name('pengabdian.pelaksanaan.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Dosen\PelaksanaanController::class, 'indexPengabdian'])->name('index');
            Route::get('{id_proposal}/logbook', [\App\Http\Controllers\Dosen\PelaksanaanController::class, 'logbookPengabdian'])->name('logbook');
            Route::post('{id_proposal}/logbook', [\App\Http\Controllers\Dosen\PelaksanaanController::class, 'storeLogbookPengabdian'])->name('logbook.store');
            Route::delete('{id_proposal}/logbook/{id_catatan}', [\App\Http\Controllers\Dosen\PelaksanaanController::class, 'destroyLogbookPengabdian'])->name('logbook.destroy');

            Route::get('{id_proposal}/laporan-akhir', [\App\Http\Controllers\Dosen\PelaksanaanController::class, 'laporanAkhirPengabdian'])->name('laporan-akhir');
            Route::post('{id_proposal}/laporan-akhir', [\App\Http\Controllers\Dosen\PelaksanaanController::class, 'storeLaporanAkhirPengabdian'])->name('laporan-akhir.store');
        });

        // Master Dokumen
        Route::get('master-dokumen', [\App\Http\Controllers\Dosen\MasterDokumenController::class, 'index'])->name('master_dokumen.index');
    });

    // ── Reviewer Routes (Khusus Reviewer) ────────────────────────────────────
    Route::middleware(['role:DOSEN'])->prefix('reviewer')->name('reviewer.')->group(function () {
        Route::prefix('penelitian')->name('penelitian.')->group(function () {
            Route::get('penugasan', [\App\Http\Controllers\Reviewer\PenugasanController::class, 'index'])->name('penugasan.index');
            Route::get('penugasan/{id_penugasan}/edit', [\App\Http\Controllers\Reviewer\PenugasanController::class, 'edit'])->name('penugasan.edit');
            Route::post('penugasan/{id_penugasan}', [\App\Http\Controllers\Reviewer\PenugasanController::class, 'store'])->name('penugasan.store');
        });
    });

    // ── Admin Laporan & Rekapitulasi ──────────────────────────────────────────
    Route::middleware(['role:ADMIN,OPERATOR'])->prefix('admin')->name('admin.')->group(function () {
        // Verifikasi Laporan Akhir
        Route::get('laporan', [\App\Http\Controllers\Admin\LaporanAdminController::class, 'index'])->name('laporan.index');
        Route::post('laporan/{id_lapakhir}/verifikasi', [\App\Http\Controllers\Admin\LaporanAdminController::class, 'verifikasi'])->name('laporan.verifikasi');

        // Rekapitulasi & PDF Export
        Route::get('rekapitulasi', [\App\Http\Controllers\Admin\RekapitulasiController::class, 'index'])->name('rekapitulasi.index');
        Route::get('rekapitulasi/export-pdf', [\App\Http\Controllers\Admin\RekapitulasiController::class, 'exportPdf'])->name('rekapitulasi.pdf');
        Route::get('rekapitulasi/export-excel', [\App\Http\Controllers\Admin\RekapitulasiController::class, 'exportExcel'])->name('rekapitulasi.excel');
        Route::get('proposal/{id_proposal}/cetak-spk', [\App\Http\Controllers\Admin\RekapitulasiController::class, 'cetakSpk'])->name('proposal.cetak_spk');

        // Pengaturan Aplikasi
        Route::get('pengaturan', [\App\Http\Controllers\Admin\PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::post('pengaturan', [\App\Http\Controllers\Admin\PengaturanController::class, 'update'])->name('pengaturan.update');
    });

    // ── Keuangan Routes ───────────────────────────────────────────────────────
    Route::middleware(['role:KEUANGAN,ADMIN'])->prefix('keuangan')->name('keuangan.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Keuangan\KeuanganController::class, 'index'])->name('dashboard');
        Route::post('{id_proposal}/cairkan', [\App\Http\Controllers\Keuangan\KeuanganController::class, 'cairkanTermin'])->name('cairkan');
        
        // Laporan Keuangan
        Route::get('laporan', [\App\Http\Controllers\Keuangan\KeuanganController::class, 'laporan'])->name('laporan');
        Route::get('laporan/export-excel', [\App\Http\Controllers\Keuangan\KeuanganController::class, 'exportExcel'])->name('laporan.excel');
        Route::get('laporan/export-pdf', [\App\Http\Controllers\Keuangan\KeuanganController::class, 'exportPdf'])->name('laporan.pdf');
    });

    // ── Pimpinan Routes ───────────────────────────────────────────────────────
    Route::middleware(['role:PIMPINAN,ADMIN'])->prefix('pimpinan')->name('pimpinan.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Pimpinan\PimpinanController::class, 'index'])->name('dashboard');
        Route::get('/laporan', [\App\Http\Controllers\Pimpinan\PimpinanController::class, 'laporan'])->name('laporan');
        Route::get('/proposal/{id_proposal}/cetak-pdf', [\App\Http\Controllers\Pimpinan\PimpinanController::class, 'cetakProposal'])->name('proposal.cetak');
        Route::get('/proposal/{id_proposal}/detail', [\App\Http\Controllers\Pimpinan\PimpinanController::class, 'detail'])->name('proposal.detail');
    });

    // ── Notifikasi Routes ─────────────────────────────────────────────────────
    Route::get('notifikasi', [\App\Http\Controllers\NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::post('notifikasi/{id}/read', [\App\Http\Controllers\NotifikasiController::class, 'markRead'])->name('notifikasi.read');
    Route::post('notifikasi/read-all', [\App\Http\Controllers\NotifikasiController::class, 'markAllRead'])->name('notifikasi.read_all');
});

// ── Wildcard Storage Fallback ───────────────────────────────────────────────
Route::get('storage/{path}', [\App\Http\Controllers\StorageController::class, 'serve'])->where('path', '.*');


