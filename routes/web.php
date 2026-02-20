<?php
// routes/web.php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\Admin\PositionController;
use Illuminate\Support\Facades\Route;

// ── Landing Page ─────────────────────────────────────────────────────────
Route::get('/', fn() => view('welcome'))->name('home');

// ── Public Application Portal ───────────────────────────────────────────
Route::prefix('apply')->name('apply.')->group(function () {
    Route::get('/',                   [ApplicationController::class, 'index'])->name('index');
    Route::get('/{position}',         [ApplicationController::class, 'apply'])->name('form');
    Route::post('/{position}',        [ApplicationController::class, 'store'])->name('store');
    Route::get('/done/{application}', [ApplicationController::class, 'confirmation'])->name('confirmation');
});

// ── Auth ─────────────────────────────────────────────────────────────────
Route::get('/admin/login',   [LoginController::class, 'showLogin'])->name('login');
Route::post('/admin/login',  [LoginController::class, 'login'])->name('login.submit');
Route::post('/admin/logout', [LoginController::class, 'logout'])->name('logout');

// ── Admin (requires auth) ────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── Positions ──────────────────────────────────────────────────────
    Route::prefix('positions')->name('positions.')->group(function () {
        Route::get('/',                        [PositionController::class, 'index'])->name('index');
        Route::get('/{position}/edit',         [PositionController::class, 'edit'])->name('edit');
        Route::patch('/{position}',            [PositionController::class, 'update'])->name('update');
        Route::patch('/{position}/toggle',     [PositionController::class, 'toggle'])->name('toggle');
    });

    // ── Applications ───────────────────────────────────────────────────
    Route::prefix('applications')->name('applications.')->group(function () {
        Route::get('/',                       [AdminApplicationController::class, 'index'])->name('index');
        Route::get('/rankings',               [AdminApplicationController::class, 'rankings'])->name('rankings');
        Route::get('/export',                 [AdminApplicationController::class, 'export'])->name('export');
        Route::get('/{application}',          [AdminApplicationController::class, 'show'])->name('show');
        Route::patch('/{application}/status', [AdminApplicationController::class, 'updateStatus'])->name('status');
        Route::delete('/{application}',       [AdminApplicationController::class, 'destroy'])->name('destroy');
    });

});