<?php

use App\Http\Controllers\Admin\AddUserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InterviewRoundController;
use App\Http\Controllers\Admin\JobController;
use App\Http\Controllers\CandidateController;
use app\Http\Middleware\PreventBackHistory;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\RoleController;


// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('user.dashboard');
Route::get('/career-form', [HomeController::class, 'careerForm'])->name('career.form');
Route::post('/candidate-form', [CandidateController::class, 'store'])->name('candidate.store');
Route::post('/upload-resume/{job_id}', [CandidateController::class, 'uploadResume'])->name('resume.upload');
Route::post('/parse-resume', [CandidateController::class, 'parseResume'])->name('candidate.parseResume');

Route::get('/admin', function () {
    if (auth()->check()) {
        return redirect()->route(
            auth()->user()->role === 'admin' ? 'admin.dashboard' : 'user.dashboard'
        );
    }
    return redirect()->route('login');
});

// Auth Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('user.logout');

// Admin Routes
Route::prefix('admin')->middleware('auth')->group(function () {
    // routes/web.php
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/dashboard-data', [DashboardController::class, 'data'])->name('admin.dashboard.data');


    // Role Routes
    Route::prefix('roles')->group(function () {
        Route::get('/', [RoleController::class, 'index'])->name('roles.index');
        Route::get('/create', [RoleController::class, 'create'])->name('roles.create');
        Route::post('/', [RoleController::class, 'store'])->name('roles.store');
        Route::get('/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
        Route::put('/{role}', [RoleController::class, 'update'])->name('roles.update');
        Route::delete('/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');
    });
    Route::prefix('interview-rounds')->name('interview_rounds.')->group(function () {
        // Show all rounds
        Route::get('/', [InterviewRoundController::class, 'index'])->name('index');

        // Show form to create a new round
        Route::get('/create', [InterviewRoundController::class, 'create'])->name('create');

        // Store a new round
        Route::post('/', [InterviewRoundController::class, 'store'])->name('store');

        // Show form to edit a round
        Route::get('/{interviewRound}/edit', [InterviewRoundController::class, 'edit'])->name('edit');

        // Update a round
        Route::put('/{interviewRound}', [InterviewRoundController::class, 'update'])->name('update');

        // Delete a round
        Route::delete('/{interviewRound}', [InterviewRoundController::class, 'destroy'])->name('destroy');
    });


    Route::prefix('users')->group(function () {
        Route::get('/', [AddUserController::class, 'index'])->name('users.index');
        Route::get('/create', [AddUserController::class, 'create'])->name('users.create');
        Route::post('/', [AddUserController::class, 'store'])->name('users.store');
        Route::get('/{user}/edit', [AddUserController::class, 'edit'])->name('users.edit');
        Route::put('/{user}', [AddUserController::class, 'update'])->name('users.update');
        Route::delete('/{user}', [AddUserController::class, 'destroy'])->name('users.destroy');

    });
    Route::prefix('jobs')->group(function () {
        Route::get('/', [JobController::class, 'index'])->name('jobs.index');
        Route::get('/create', [JobController::class, 'create'])->name('jobs.create');
        Route::post('/', [JobController::class, 'store'])->name('jobs.store');
        Route::get('/{job}', [JobController::class, 'show'])->name('jobs.show');
        Route::get('/{job}/edit', [JobController::class, 'edit'])->name('jobs.edit');
        Route::put('/{job}', [JobController::class, 'update'])->name('jobs.update');
        Route::delete('/{job}', [JobController::class, 'destroy'])->name('jobs.destroy');
    });


    Route::prefix('candidates')->name('candidates.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\CandidateController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Admin\CandidateController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\Admin\CandidateController::class, 'store'])->name('store');
        Route::get('/{id}', [\App\Http\Controllers\Admin\CandidateController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [\App\Http\Controllers\Admin\CandidateController::class, 'edit'])->name('edit');
        Route::put('/{id}', [\App\Http\Controllers\Admin\CandidateController::class, 'update'])->name('update');
        Route::delete('/{id}', [\App\Http\Controllers\Admin\CandidateController::class, 'destroy'])->name('destroy');
        Route::post('/interview/{id}/remarks', [\App\Http\Controllers\Admin\CandidateController::class, 'storeRemark'])->name('remarks.store');

    });
    Route::post('candidates/{id}/send-mail', [App\Http\Controllers\Admin\CandidateController::class, 'sendMail'])->name('admin.candidates.sendMail');


});

