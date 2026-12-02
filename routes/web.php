<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController, DashboardController, AccountController, JournalController, ReportController, UserController};

Route::get('/', fn() => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('accounts', AccountController::class)->except(['show']);
    Route::resource('journals', JournalController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::get('/reports/ledger', [ReportController::class, 'ledger'])->name('reports.ledger');
    Route::get('/reports/trial-balance', [ReportController::class, 'trialBalance'])->name('reports.trial');
    Route::get('/reports/income-statement', [ReportController::class, 'incomeStatement'])->name('reports.income');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
    Route::middleware('role:Developer,Pemilik')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
    Route::get('/profile', fn() => view('profile'))->name('profile');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
});
