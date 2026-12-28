<?php

use App\Enums\RoleName;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\CertificateVerificationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExamSessionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ModulePlaceholderController;
use App\Http\Controllers\ProctorSessionController;
use App\Http\Controllers\QuestionBankController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/certificates/verify', CertificateVerificationController::class)->name('certificates.verify');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::get('/certificates/attempt/{attempt}/download', [CertificateController::class, 'downloadAttempt'])->name('certificates.download');

    // Admin routes
    Route::middleware(['role:'.RoleName::Admin->value])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('users', ModulePlaceholderController::class)->defaults('section', 'admin.users')->name('users');
            Route::get('master', ModulePlaceholderController::class)->defaults('section', 'admin.master')->name('master');
            Route::get('olympiads', ModulePlaceholderController::class)->defaults('section', 'admin.olympiads')->name('olympiads');
            Route::get('announcements', ModulePlaceholderController::class)->defaults('section', 'admin.announcements')->name('announcements');

            // Pengaturan Sertifikat (diadopsi dari Hospital-System)
            Route::get('certificates/settings', [CertificateController::class, 'settings'])->name('certificates.settings');
            Route::post('certificates/settings', [CertificateController::class, 'updateSettings'])->name('certificates.settings.update');
            Route::get('certificates/preview', [CertificateController::class, 'previewSample'])->name('certificates.preview');
        });

    // Guru (and Admin) routes
    Route::middleware(['role:'.RoleName::Guru->value.'|'.RoleName::Admin->value])
        ->prefix('guru')
        ->name('guru.')
        ->group(function () {
            Route::get('questions', [QuestionBankController::class, 'index'])->name('questions');
            Route::post('questions', [QuestionBankController::class, 'store'])->name('questions.store');
            Route::post('questions/select', [QuestionBankController::class, 'updateSelection'])->name('questions.select');
            Route::post('questions/randomize', [QuestionBankController::class, 'processAcakSoal'])->name('questions.randomize');
            Route::delete('questions/{question}', [QuestionBankController::class, 'destroy'])->name('questions.destroy');

            Route::get('exams', ModulePlaceholderController::class)->defaults('section', 'guru.exams')->name('exams');
            Route::get('grading', ModulePlaceholderController::class)->defaults('section', 'guru.grading')->name('grading');
        });

    // Pengawas (and Admin) routes
    Route::middleware(['role:'.RoleName::Pengawas->value.'|'.RoleName::Admin->value])
        ->prefix('pengawas')
        ->name('pengawas.')
        ->group(function () {
            Route::get('sessions', [ProctorSessionController::class, 'index'])->name('sessions');
            Route::post('tokens', [ProctorSessionController::class, 'generateToken'])->name('tokens.store');
            Route::post('exams/{exam}/session-token', [ProctorSessionController::class, 'generateSessionToken'])->name('exams.session-token');
            Route::post('exams/{exam}/users/{user}/reset', [ProctorSessionController::class, 'resetAttempt'])->name('exams.reset');
        });

    // Siswa / Peserta (and Admin) routes
    Route::middleware(['role:'.RoleName::Siswa->value.'|'.RoleName::Admin->value])
        ->prefix('siswa')
        ->name('siswa.')
        ->group(function () {
            Route::get('exams', [ExamSessionController::class, 'index'])->name('exams');
            Route::post('exams/start', [ExamSessionController::class, 'start'])->name('exams.start');
            Route::get('exams/take/{attempt}', [ExamSessionController::class, 'take'])->name('exams.take');
            Route::post('exams/{attempt}/submit', [ExamSessionController::class, 'submit'])->name('exams.submit');
            Route::get('exams/{attempt}/review', [ExamSessionController::class, 'review'])->name('exams.review');

            Route::get('olympiads', ModulePlaceholderController::class)->defaults('section', 'siswa.olympiads')->name('olympiads');
        });
});

require __DIR__.'/settings.php';
