<?php

use App\Enums\RoleName;
use App\Http\Controllers\CertificateVerificationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ModulePlaceholderController;
use App\Http\Controllers\QuestionBankController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/certificates/verify', CertificateVerificationController::class)->name('certificates.verify');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    // Admin routes
    Route::middleware(['role:'.RoleName::Admin->value])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('users', ModulePlaceholderController::class)->defaults('section', 'admin.users')->name('users');
            Route::get('master', ModulePlaceholderController::class)->defaults('section', 'admin.master')->name('master');
            Route::get('olympiads', ModulePlaceholderController::class)->defaults('section', 'admin.olympiads')->name('olympiads');
            Route::get('announcements', ModulePlaceholderController::class)->defaults('section', 'admin.announcements')->name('announcements');
        });

    // Guru (and Admin) routes
    Route::middleware(['role:'.RoleName::Guru->value.'|'.RoleName::Admin->value])
        ->prefix('guru')
        ->name('guru.')
        ->group(function () {
            Route::get('questions', [QuestionBankController::class, 'index'])->name('questions');
            Route::get('exams', ModulePlaceholderController::class)->defaults('section', 'guru.exams')->name('exams');
            Route::get('grading', ModulePlaceholderController::class)->defaults('section', 'guru.grading')->name('grading');
        });

    // Pengawas (and Admin) routes
    Route::middleware(['role:'.RoleName::Pengawas->value.'|'.RoleName::Admin->value])
        ->prefix('pengawas')
        ->name('pengawas.')
        ->group(function () {
            Route::get('sessions', ModulePlaceholderController::class)->defaults('section', 'pengawas.sessions')->name('sessions');
        });

    // Siswa / Peserta (and Admin) routes
    Route::middleware(['role:'.RoleName::Siswa->value.'|'.RoleName::Admin->value])
        ->prefix('siswa')
        ->name('siswa.')
        ->group(function () {
            Route::get('exams', ModulePlaceholderController::class)->defaults('section', 'siswa.exams')->name('exams');
            Route::get('olympiads', ModulePlaceholderController::class)->defaults('section', 'siswa.olympiads')->name('olympiads');
        });
});

require __DIR__.'/settings.php';
