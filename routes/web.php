<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\Admin\DudiController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\PembimbingController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KegiatanController;
use App\Models\Siswa;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\Group;

Route::get('/', function () {
    return view('auth.login');
});

//Auth routes login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});


Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

//Routes Admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('pembimbing', PembimbingController::class);
    Route::resource('siswa', SiswaController::class);
    Route::resource('kelas', KelasController::class)->parameters([
        "kelas" => "kelas"
    ]);
    Route::resource('dudi', DudiController::class);

    Route::get('/kegiatan', [KegiatanController::class, 'kegiatan'])->name('kegiatan');
    Route::get('/absensi', [AbsensiController::class, 'absensi'])->name('absensi');
});

Route::prefix('siswa')->name('siswa.')->middleware(['auth', 'role:siswa'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('kegiatan', KegiatanController::class);
    Route::resource('absensi', AbsensiController::class);
    Route::get('/absensi/pulang/{id}', [AbsensiController::class, 'absensiPulang'])->name('absensi.pulang');
    Route::get('/profile', [SiswaController::class, 'profileSiswa'])->name('profile');
    Route::put('/profile/update', [SiswaController::class, 'profileUpdate'])->name('profile.update');
});

Route::prefix('pembimbing')->name('pembimbing.')->middleware(['auth', 'role:pembimbing'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/siswa', [SiswaController::class, 'siswa'])->name('siswa.index');
    Route::get('/siswa/kegiatan/{id}', [SiswaController::class, 'siswaKegiatan'])->name('siswa.kegiatan');
    Route::put('/siswa/kegiatan/update/{id}', [SiswaController::class, 'siswaKegiatanUpdate'])->name('siswa.kegiatan.update');
    Route::get('/siswa/absensi/{id}', [SiswaController::class,'siswaAbsensi'])->name('siswa.absensi');
});

