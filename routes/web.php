<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ReceptionistController;
use App\Http\Controllers\MedicalRecordController;
use Illuminate\Support\Facades\Route;

// buat home
Route::get('/', function () {
    return view('home');
})->name('home');
// authentication
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// appoitment pasien yang ga login
Route::prefix('appointments')->name('appointments.')->group(function () {
    Route::get('/', [AppointmentController::class, 'choosePolyclinic'])->name('index');
    Route::get('/create/{poli}', [AppointmentController::class, 'create'])->name('create');
    Route::post('/store', [AppointmentController::class, 'store'])->name('store');
});
Route::prefix('receptionist')->name('resepsionist.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [ReceptionistController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/chart', [ReceptionistController::class, 'chart'])->name('dashboard.chart');
    // Pendaftaran pasien (tanpa CRUD)
    Route::get('/pendaftaran', [ReceptionistController::class, 'index'])->name('pendaftaran.index');
    Route::post('/pendaftaran/kirim/{id}', [ReceptionistController::class, 'kirimKeDokter'])->name('pendaftaran.kirim');
    Route::post('/pendaftaran/{id}/bayar', [ReceptionistController::class, 'bayar']) ->name('pendaftaran.bayar');
    Route::get('/pendaftaran/tiket/{id}', [ReceptionistController::class, 'tiketPdf'])->name('pendaftaran.tiket.pdf');
    Route::delete('/pendaftaran/{id}', [ReceptionistController::class, 'destroy'])->name('pendaftaran.delete');
    // Jadwal dokter (CRUD)
    Route::prefix('/jadwal-dokter')->name('jadwal.')->group(function () {
        Route::get('/', [ReceptionistController::class, 'jadwalIndex'])->name('index');
        Route::get('/create', [ReceptionistController::class, 'jadwalCreate'])->name('create');
        Route::post('/store', [ReceptionistController::class, 'jadwalStore'])->name('store');
        Route::get('/{id}/edit', [ReceptionistController::class, 'jadwalEdit'])->name('edit');
        Route::put('/update/{id}', [ReceptionistController::class, 'jadwalUpdate'])->name('update');
        Route::delete('/delete/{id}', [ReceptionistController::class, 'jadwalDestroy'])->name('delete');
        Route::get('/trash', [ReceptionistController::class, 'jadwalTrash'])->name('trash');
        Route::patch('/restore/{id}', [ReceptionistController::class, 'jadwalRestore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [ReceptionistController::class, 'jadwalDeletePermanent'])->name('delete_permanent');
        Route::get('/export', [ReceptionistController::class, 'jadwalExport'])->name('export');


    });
});
Route::get('/janji', [AppointmentController::class, 'create'])->name('janji');
Route::post('/janji/store', [AppointmentController::class, 'store'])->name('janji.store');

Route::prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/dashboard', [DoctorController::class, 'dashboard'])->name('dashboard');
    Route::get('/konfirmasi', [DoctorController::class, 'konfirmasiList'])->name('konfirmasi');
    Route::post('/konfirmasi/{id}', [DoctorController::class, 'konfirmasiAction'])->name('konfirmasi.action');
    Route::get('/rekam-medis', [DoctorController::class, 'rekamMedis'])->name('rekam-medis');
    Route::get('/rekam-medis/form/{id}', [DoctorController::class, 'formMedicalRecord'])->name('rekam-medis.form');
    Route::post('/rekam-medis/store', [DoctorController::class, 'storeMedicalRecord'])->name('rekam-medis.store');
    Route::get('/rekam-medis/pdf/{id}', [DoctorController::class, 'generatePdf'])->name('rekam-medis.pdf');
});
Route::prefix('doctor')->name('doctor.')->group(function() {
    Route::get('rekam-medis', [MedicalRecordController::class, 'index'])->name('rekam_medis.index');
    Route::get('rekam-medis/create/{appointment}', [MedicalRecordController::class, 'create'])->name('rekam_medis.create');
    Route::post('rekam-medis/store', [MedicalRecordController::class, 'store'])->name('rekam_medis.store');
    Route::get('rekam-medis/pdf/{appointment}', [MedicalRecordController::class, 'generatePDF'])->name('rekam_medis.pdf');
});

