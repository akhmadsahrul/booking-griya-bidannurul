<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BidanController;
use App\Http\Controllers\ProfilePasienController;
use App\Http\Controllers\KeluargaController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\AdminBidanController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LaporanbookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ForgotPasswordController;


// LOGIN & REGISTER
Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
Route::post('/masuk', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Landing Page
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/bidan', [HomeController::class, 'bidan'])->name('doctor');
Route::get('/layanan', [HomeController::class, 'layanan'])->name('homelayanan');

Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
Route::view('/riwayatbooking', 'riwayatbooking')->name('riwayatbooking');



Route::get('/lupa-password', [ForgotPasswordController::class, 'showForm'])
    ->name('password.request');

Route::post('/lupa-password/send-otp', [ForgotPasswordController::class, 'sendOtp'])
    ->name('password.send.otp');

Route::post('/lupa-password/reset', [ForgotPasswordController::class, 'resetPassword'])
    ->name('password.reset');
Route::post('/lupa-password/verify-otp', [ForgotPasswordController::class, 'verifyOtp'])
    ->name('password.verify.otp');

// AJAX
Route::get('/ajax/bidan/{layanan_id}', [BookingController::class, 'getBidanByLayanan']);
Route::get('/ajax/jadwal/{bidan_id}', [BookingController::class, 'getJadwalByBidan']);
Route::get('/ajax/jam-booking/{bidan}/{tanggal}', function ($bidan, $tanggal) {

    $jadwal = \App\Models\JadwalBidan::where('bidan_id', $bidan)
        ->where('tanggal', $tanggal)
        ->get();

    $result = [];

    foreach ($jadwal as $j) {

        $used = \App\Models\Booking::where('bidan_id', $bidan)
            ->where('tanggal_booking', $tanggal)
            ->where('jam_booking', $j->jam_mulai)
            ->whereNotIn('status', ['batal'])
            ->count();

        $result[] = [
            'jam_mulai' => $j->jam_mulai,
            'jam_selesai' => $j->jam_selesai,
            'sisa' => max(0, $j->kuota - $used),
        ];
    }

    return response()->json($result);
});





Route::middleware(['auth', 'role:pasien'])->group(function () {

    // PROFILE
    Route::get('/profile-pasien', [ProfilePasienController::class, 'index'])->name('profile.pasien');
    Route::post('/profile-pasien/update', [ProfilePasienController::class, 'update'])->name('profile.pasien.update');

    // KELUARGA
    Route::post('/keluarga/store', [KeluargaController::class, 'store'])->name('keluarga.store');
    Route::get('/keluarga/delete/{id}', [KeluargaController::class, 'destroy'])->name('keluarga.delete');
    Route::get('/keluarga/edit/{id}', [KeluargaController::class, 'edit'])->name('keluarga.edit');
    Route::post('/keluarga/update/{id}', [KeluargaController::class, 'update'])->name('keluarga.update');

    // BOOKING
    Route::get('/booking', [BookingController::class, 'create'])->name('booking.index');
    Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/kartu-booking/{id}', [BookingController::class, 'kartu'])->name('booking.kartu');

    Route::get('/riwayat-booking', [BookingController::class, 'riwayat'])->name('riwayat.booking');
    Route::put('/booking/batal/{id}', [BookingController::class, 'batal']);




    // Ubah Password
    Route::get('/ubah-sandi', fn() => view('ubahsandi'))->name('password.edit.pasien');
    Route::post('/ubah-sandi', [AuthController::class, 'updatePasswordPasien'])
        ->name('password.update.pasien');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');


    // BOOKING ADMIN
    Route::prefix('booking')->group(function () {
        Route::get('/', [BookingController::class, 'indexAdmin'])->name('databooking');
        Route::get('/approve/{id}', [BookingController::class, 'approve']);
        Route::get('/cancel/{id}', [BookingController::class, 'cancel']);
        Route::get('/done/{id}', [BookingController::class, 'done']);
    });

    // BIDAN
    Route::get('/bidan', [BidanController::class, 'index'])->name('bidan.index');
    Route::post('/bidan/store', [BidanController::class, 'store'])->name('bidan.store');
    Route::put('/bidan/update/{id}', [BidanController::class, 'update'])->name('bidan.update');
    Route::get('/bidan/delete/{id}', [BidanController::class, 'destroy'])->name('bidan.delete');

    // ASSIGN LAYANAN
    Route::get('/assign-layanan', [AdminBidanController::class, 'assignLayanan'])->name('assign_layanan');
    Route::post('/assign-layanan', [AdminBidanController::class, 'storeAssignLayanan'])->name('assign_layanan.store');

    // JADWAL BIDAN
    Route::get('/jadwal', [AdminBidanController::class, 'jadwalIndex'])->name('jadwal.index');
    Route::post('/jadwal', [AdminBidanController::class, 'jadwalStore'])->name('jadwal.store');
    Route::get('/jadwal/{id}/edit', [AdminBidanController::class, 'jadwalEdit'])->name('jadwal.edit');
    Route::put('/jadwal/{id}', [AdminBidanController::class, 'jadwalUpdate'])->name('jadwal.update');
    Route::delete('/jadwal/{id}', [AdminBidanController::class, 'jadwalDestroy'])->name('jadwal.destroy');

    // PASIEN (manage dari admin)
    Route::resource('pasien', PasienController::class);

    // LAYANAN
    Route::resource('layanan', LayananController::class);



    // LAPORAN
    Route::get('/admin/laporan/booking', [LaporanbookingController::class, 'index'])->name('laporan.booking');
});
