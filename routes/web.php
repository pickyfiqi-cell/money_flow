<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\TransactionController;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Dashboard\Index as DashboardIndex;
use App\Livewire\Transaction\Index as TransactionIndex;

Route::get('/', Login::class)->name('home');
Route::get('login', Login::class)->name('login');
Route::get('register', Register::class)->name('register');
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('dashboard', DashboardIndex::class)->name('dashboard');
    Route::get('transactions', TransactionIndex::class)->name('transactions');
    Route::get('export-transactions', [TransactionController::class, 'exportPdf'])->name('transactions.export.pdf');
});
