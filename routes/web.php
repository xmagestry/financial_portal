<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ARController;
use App\Http\Controllers\APController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AttachmentController;


Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth');
Route::get('/expenses', [ExpenseController::class, 'index'])->middleware('auth');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth.session'])->group(function() {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // AR
    Route::get('/ar/invoices', [ARController::class, 'index']);
    Route::get('/ar/invoices/create', [ARController::class, 'create']);
    Route::post('/ar/invoices', [ARController::class, 'store']);
    Route::get('/ar/invoices/{id}', [ARController::class, 'show']);
    Route::post('/ar/invoices/{id}/payments', [ARController::class, 'addPayment']);

    // AP
    Route::get('/ap/bills', [APController::class, 'index']);
    Route::get('/ap/bills/create', [APController::class, 'create']);
    Route::post('/ap/bills', [APController::class, 'store']);
    Route::get('/ap/bills/{id}', [APController::class, 'show']);
    Route::post('/ap/bills/{id}/payments', [APController::class, 'addPayment']);

    // Expenses
    Route::get('/expenses', [ExpenseController::class, 'index']);
    Route::get('/expenses/create', [ExpenseController::class, 'create']);
    Route::post('/expenses', [ExpenseController::class, 'store']);

    // Budgets
    Route::get('/budgets', [BudgetController::class, 'index']);
    Route::post('/budgets', [BudgetController::class, 'store']);

    // Reports (stubs)
    Route::get('/reports/income-statement', [ReportController::class, 'incomeStatement']);
    Route::get('/reports/cashflow', [ReportController::class, 'cashflow']);

    // Attachments (presign stub)
    Route::post('/attachments', [AttachmentController::class, 'store']);
});
