<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Livewire\Cashflow\Dashboard;
use App\Livewire\Cashflow\Income;
use App\Livewire\Cashflow\Expense;
use App\Livewire\Cashflow\Reports;

Route::get('/', function () {
    return redirect('/login');
});

Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/income', Income::class)->name('income');
    Route::get('/expense', Expense::class)->name('expense');
    Route::get('/reports', Reports::class)->name('reports');
});
