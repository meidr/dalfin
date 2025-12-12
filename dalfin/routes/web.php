<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Dashboard redirect based on role
Route::get('/dashboard', function () {
    $user = auth()->user();
    
    return match($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'dosen' => redirect()->route('dosen.dashboard'),
        'mahasiswa' => redirect()->route('mahasiswa.dashboard'),
        default => redirect()->route('login'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== ADMIN ROUTES =====
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Users Management
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');
    Route::post('/users/import', [AdminController::class, 'importUsers'])->name('users.import');
    Route::get('/users/template', [AdminController::class, 'downloadTemplate'])->name('users.template');
    
    // Prodi Management
    Route::get('/prodi', [AdminController::class, 'prodi'])->name('prodi');
    Route::post('/prodi', [AdminController::class, 'storeProdi'])->name('prodi.store');
    Route::put('/prodi/{prodi}', [AdminController::class, 'updateProdi'])->name('prodi.update');
    Route::delete('/prodi/{prodi}', [AdminController::class, 'deleteProdi'])->name('prodi.delete');
    
    // Tahun Akademik
    Route::get('/tahun-akademik', [AdminController::class, 'tahunAkademik'])->name('tahun-akademik');
    Route::post('/tahun-akademik', [AdminController::class, 'storeTahunAkademik'])->name('tahun-akademik.store');
    Route::post('/tahun-akademik/{tahunAkademik}/set-aktif', [AdminController::class, 'setAktifTahunAkademik'])->name('tahun-akademik.set-aktif');
    
    // Pembimbing & Penguji
    Route::get('/pembimbing-penguji', [AdminController::class, 'pembimbingPenguji'])->name('pembimbing-penguji');
    Route::post('/pembimbing-penguji', [AdminController::class, 'storePembimbingPenguji'])->name('pembimbing-penguji.store');
    Route::put('/pembimbing-penguji/{pembimbingPenguji}', [AdminController::class, 'updatePembimbingPenguji'])->name('pembimbing-penguji.update');
    
    // Jadwal Ujian
    Route::get('/jadwal-ujian', [AdminController::class, 'jadwalUjian'])->name('jadwal-ujian');
    Route::post('/jadwal-ujian', [AdminController::class, 'storeJadwalUjian'])->name('jadwal-ujian.store');
    Route::put('/jadwal-ujian/{jadwalUjian}', [AdminController::class, 'updateJadwalUjian'])->name('jadwal-ujian.update');
    
    // Monitoring
    Route::get('/monitoring', [AdminController::class, 'monitoring'])->name('monitoring');
    Route::post('/monitoring/{progress}/verifikasi', [AdminController::class, 'verifikasiKelulusan'])->name('monitoring.verifikasi');
});

// ===== MAHASISWA ROUTES =====
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', [MahasiswaController::class, 'dashboard'])->name('dashboard');
    
    // Pengajuan Judul
    Route::get('/pengajuan-judul', [MahasiswaController::class, 'pengajuanJudul'])->name('pengajuan-judul');
    Route::get('/pengajuan-judul/create', [MahasiswaController::class, 'createPengajuanJudul'])->name('pengajuan-judul.create');
    Route::post('/pengajuan-judul', [MahasiswaController::class, 'storePengajuanJudul'])->name('pengajuan-judul.store');
    
    // Dokumen
    Route::get('/dokumen', [MahasiswaController::class, 'dokumen'])->name('dokumen');
    Route::get('/dokumen/upload', [MahasiswaController::class, 'uploadDokumen'])->name('dokumen.upload');
    Route::post('/dokumen', [MahasiswaController::class, 'storeDokumen'])->name('dokumen.store');
    
    // Bimbingan
    Route::get('/bimbingan', [MahasiswaController::class, 'bimbingan'])->name('bimbingan');
    Route::get('/bimbingan/create', [MahasiswaController::class, 'createBimbingan'])->name('bimbingan.create');
    Route::post('/bimbingan', [MahasiswaController::class, 'storeBimbingan'])->name('bimbingan.store');
    
    // Jadwal Ujian
    Route::get('/jadwal-ujian', [MahasiswaController::class, 'jadwalUjian'])->name('jadwal-ujian');
    
    // Nilai
    Route::get('/nilai', [MahasiswaController::class, 'nilai'])->name('nilai');
    
    // Profile
    Route::get('/profile', [MahasiswaController::class, 'editProfile'])->name('profile');
    Route::put('/profile', [MahasiswaController::class, 'updateProfile'])->name('profile.update');
    
    // PDF Downloads
    Route::get('/download/lembar-bimbingan', [\App\Http\Controllers\PDFController::class, 'lembarBimbingan'])->name('download.lembar-bimbingan');
    Route::get('/download/berita-acara', [\App\Http\Controllers\PDFController::class, 'beritaAcaraSidang'])->name('download.berita-acara');
    
    // Cetak (Legacy)
    Route::get('/cetak/lembar-pengesahan', [MahasiswaController::class, 'cetakLembarPengesahan'])->name('cetak.lembar-pengesahan');
});

// ===== DOSEN ROUTES =====
Route::middleware(['auth', 'role:dosen'])->prefix('dosen')->name('dosen.')->group(function () {
    Route::get('/dashboard', [DosenController::class, 'dashboard'])->name('dashboard');
    
    // Pembimbing - Pengajuan Judul
    Route::get('/pengajuan-judul', [DosenController::class, 'pengajuanJudul'])->name('pengajuan-judul');
    Route::get('/pengajuan-judul/{pengajuanJudul}/review', [DosenController::class, 'reviewPengajuanJudul'])->name('pengajuan-judul.review');
    Route::put('/pengajuan-judul/{pengajuanJudul}', [DosenController::class, 'updatePengajuanJudul'])->name('pengajuan-judul.update');
    
    // Pembimbing - Mahasiswa Bimbingan
    Route::get('/mahasiswa-bimbingan', [DosenController::class, 'mahasiswaBimbingan'])->name('mahasiswa-bimbingan');
    Route::get('/mahasiswa/{user}/detail', [DosenController::class, 'detailMahasiswa'])->name('mahasiswa.detail');
    Route::post('/mahasiswa/{user}/layak-ujian', [DosenController::class, 'verifikasiLayakUjian'])->name('mahasiswa.layak-ujian');
    
    // Pembimbing - Dokumen
    Route::get('/dokumen/{dokumen}/review', [DosenController::class, 'reviewDokumen'])->name('dokumen.review');
    Route::put('/dokumen/{dokumen}', [DosenController::class, 'updateDokumen'])->name('dokumen.update');
    
    // Pembimbing - Bimbingan
    Route::get('/jadwal-bimbingan', [DosenController::class, 'jadwalBimbingan'])->name('jadwal-bimbingan');
    Route::put('/bimbingan/{bimbingan}', [DosenController::class, 'updateBimbingan'])->name('bimbingan.update');
    
    // Penguji - Mahasiswa
    Route::get('/mahasiswa-uji', [DosenController::class, 'mahasiswaUji'])->name('mahasiswa-uji');
    
    // Penguji - Nilai
    Route::get('/jadwal-ujian/{jadwalUjian}/input-nilai', [DosenController::class, 'inputNilai'])->name('input-nilai');
    Route::post('/jadwal-ujian/{jadwalUjian}/nilai', [DosenController::class, 'storeNilai'])->name('nilai.store');
    
    // Penguji - Berita Acara
    Route::post('/jadwal-ujian/{jadwalUjian}/berita-acara', [DosenController::class, 'uploadBeritaAcara'])->name('berita-acara.store');
    
    // SK Downloads
    Route::get('/sk-pembimbing/{assignment}', [\App\Http\Controllers\PDFController::class, 'skPembimbing'])->name('sk-pembimbing');
    Route::get('/sk-penguji/{assignment}', [\App\Http\Controllers\PDFController::class, 'skPenguji'])->name('sk-penguji');
});

require __DIR__.'/auth.php';
