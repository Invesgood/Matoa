<?php

use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\ComparisonController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ServicePlanController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// The landing page is for guests; signed-in users (also via "ingat saya") go straight to their dashboard.
Route::view('/', 'welcome')->middleware('guest')->name('home');
Route::view('/aksesibilitas', 'accessibility')->name('accessibility');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:login');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:register');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dasbor', DashboardController::class)->name('dashboard');

    Route::get('/karier', [CareerController::class, 'index'])->name('careers.index');
    // Before /karier/{career}, so "buat" is not read as a career slug.
    Route::get('/karier/buat', [CareerController::class, 'create'])->middleware('role:'.User::ROLE_COUNSELOR)->name('careers.create');
    Route::get('/karier/{career}', [CareerController::class, 'show'])->name('careers.show');
    Route::get('/bandingkan', ComparisonController::class)->name('careers.compare');

    Route::get('/rujukan', [ReferralController::class, 'index'])->name('referrals.index');
    Route::get('/jadwal', ScheduleController::class)->name('schedule.index');

    Route::middleware('role:'.User::ROLE_STUDENT)->group(function () {
        Route::get('/asesmen', [AssessmentController::class, 'index'])->name('assessments.index');
        Route::get('/asesmen/mulai', [AssessmentController::class, 'create'])->name('assessments.create');
        Route::post('/asesmen', [AssessmentController::class, 'store'])->name('assessments.store');
        Route::get('/asesmen/{assessment}', [AssessmentController::class, 'show'])->name('assessments.show');
        Route::patch('/asesmen/{assessment}/refleksi', [AssessmentController::class, 'reflect'])->name('assessments.reflect');

        Route::get('/konsultasi', [ConsultationController::class, 'index'])->name('consultation.index');
        Route::post('/konsultasi', [ConsultationController::class, 'store'])->middleware('throttle:consultation')->name('consultation.store');
        Route::delete('/konsultasi', [ConsultationController::class, 'destroy'])->name('consultation.destroy');

        Route::get('/rujukan/ajukan', [ReferralController::class, 'create'])->name('referrals.create');
        Route::post('/rujukan', [ReferralController::class, 'store'])->name('referrals.store');
    });

    Route::middleware('role:'.User::ROLE_COUNSELOR)->group(function () {
        Route::patch('/rujukan/{referral}', [ReferralController::class, 'update'])->name('referrals.update');

        Route::post('/karier', [CareerController::class, 'store'])->name('careers.store');
        Route::get('/karier/{career}/ubah', [CareerController::class, 'edit'])->name('careers.edit');
        Route::put('/karier/{career}', [CareerController::class, 'update'])->name('careers.update');
        Route::delete('/karier/{career}', [CareerController::class, 'destroy'])->name('careers.destroy');

        Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/unduh', [ReportController::class, 'download'])->name('reports.download');

        Route::get('/rpl', [ServicePlanController::class, 'index'])->name('service-plans.index');
        Route::get('/rpl/buat', [ServicePlanController::class, 'create'])->name('service-plans.create');
        Route::post('/rpl', [ServicePlanController::class, 'store'])->middleware('throttle:service-plans')->name('service-plans.store');
        Route::get('/rpl/{servicePlan}', [ServicePlanController::class, 'show'])->name('service-plans.show');
        Route::get('/rpl/{servicePlan}/ubah', [ServicePlanController::class, 'edit'])->name('service-plans.edit');
        Route::put('/rpl/{servicePlan}', [ServicePlanController::class, 'update'])->name('service-plans.update');
        Route::delete('/rpl/{servicePlan}', [ServicePlanController::class, 'destroy'])->name('service-plans.destroy');
    });
});
