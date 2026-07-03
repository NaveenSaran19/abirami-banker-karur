<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function() {
    return redirect()->route('login');
});

Route::get('/login', function() {
    return redirect()->route('login');
});
Route::post('/login', [AuthController::class, 'authenticate']);

Route::get('/login-Abirami', [AuthController::class, 'login'])->name('login');
Route::post('/login-Abirami', [AuthController::class, 'authenticate'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/customers/interest-analysis', function () {
    return redirect()->to('/admin/customers/interest-analysis' . (request()->getQueryString() ? '?' . request()->getQueryString() : ''));
});

Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/products', function () {
        return view('admin.products.index');
    })->name('admin.products.index');

    Route::get('/customers', [\App\Http\Controllers\CustomerController::class, 'index'])->name('admin.customers.index');
    Route::get('/customers/{id}/audit', [\App\Http\Controllers\CustomerController::class, 'audit'])->name('admin.customers.audit');
    Route::get('/customers/interest-analysis', [\App\Http\Controllers\CustomerController::class, 'calculateInterest'])->name('admin.customers.interest_analysis');
    Route::post('/customers', [\App\Http\Controllers\CustomerController::class, 'store'])->name('admin.customers.store');
    Route::delete('/customers/{id}', [\App\Http\Controllers\CustomerController::class, 'destroy'])->name('admin.customers.destroy');

    Route::get('/sales', [\App\Http\Controllers\SaleController::class, 'index'])->name('admin.sales.index');

    Route::get('/sales/create', [\App\Http\Controllers\SaleController::class, 'create'])->name('admin.sales.create');
    Route::post('/sales', [\App\Http\Controllers\SaleController::class, 'store'])->name('admin.sales.store');

    Route::get('/sales/{id}', [\App\Http\Controllers\SaleController::class, 'show'])->name('admin.sales.show');
    Route::post('/sales/{id}/update-transaction', [\App\Http\Controllers\SaleController::class, 'updateTransaction'])->name('admin.sales.update_transaction');
    Route::delete('/sales/{id}/delete-transaction', [\App\Http\Controllers\SaleController::class, 'destroy'])->name('admin.sales.delete_transaction');
 
    // Route::get('/transactions', [\App\Http\Controllers\TransactionController::class, 'index'])->name('admin.transactions.index');

    Route::get('/pawn/create', [\App\Http\Controllers\PawnController::class, 'create'])->name('admin.pawn.create');
    Route::post('/pawn', [\App\Http\Controllers\PawnController::class, 'store'])->name('admin.pawn.store');
    Route::get('/pawn/{id}/edit', [\App\Http\Controllers\PawnController::class, 'edit'])->name('admin.pawn.edit');
    Route::post('/pawn/{id}/update', [\App\Http\Controllers\PawnController::class, 'update'])->name('admin.pawn.update');
    Route::get('/pawn/redemption', [\App\Http\Controllers\PawnController::class, 'redemption'])->name('admin.pawn.redemption');
    Route::post('/pawn/{id}/redeem', [\App\Http\Controllers\PawnController::class, 'redeem'])->name('admin.pawn.redeem');
    Route::post('/pawn/{id}/renew', [\App\Http\Controllers\PawnController::class, 'renew'])->name('admin.pawn.renew');
    Route::post('/pawn/record-interest', [\App\Http\Controllers\PawnController::class, 'recordInterestPayment'])->name('admin.pawn.record_interest');
    Route::post('/pawn/record-principal', [\App\Http\Controllers\PawnController::class, 'recordPrincipalPayment'])->name('admin.pawn.record_principal');
    Route::post('/pawn/record-additional', [\App\Http\Controllers\PawnController::class, 'recordAdditionalLoan'])->name('admin.pawn.record_additional');
    Route::post('/pawn/undo-interest', [\App\Http\Controllers\PawnController::class, 'undoInterestPayment'])->name('admin.pawn.undo_interest');
    Route::post('/pawn/undo-principal', [\App\Http\Controllers\PawnController::class, 'undoPrincipalPayment'])->name('admin.pawn.undo_principal');
    Route::post('/pawn/undo-additional', [\App\Http\Controllers\PawnController::class, 'undoAdditionalLoan'])->name('admin.pawn.undo_additional');
    
    Route::get('/settings/configuration', [\App\Http\Controllers\SettingController::class, 'index'])->name('admin.settings.configuration');
    Route::post('/settings/update', [\App\Http\Controllers\SettingController::class, 'update'])->name('admin.settings.update');
    Route::post('/settings/backups/download', [\App\Http\Controllers\SettingController::class, 'downloadBackups'])->name('admin.settings.backups.download');
    
    Route::get('/security', [\App\Http\Controllers\SecurityController::class, 'index'])->name('admin.security');
    Route::post('/security/update', [\App\Http\Controllers\SecurityController::class, 'update'])->name('admin.security.update');

    // Reports Module
    Route::prefix('reports')->group(function () {
        Route::get('/pawn', [\App\Http\Controllers\ReportController::class, 'pawn'])->name('admin.reports.pawn');
        Route::get('/redemption', [\App\Http\Controllers\ReportController::class, 'redemption'])->name('admin.reports.redemption');
        Route::get('/customers', [\App\Http\Controllers\ReportController::class, 'customerSummary'])->name('admin.reports.customers');
        Route::get('/sales', [\App\Http\Controllers\ReportController::class, 'salesRegistry'])->name('admin.reports.sales');
        Route::get('/closed', [\App\Http\Controllers\ReportController::class, 'closedAccounts'])->name('admin.reports.closed');
        Route::get('/due-analysis', [\App\Http\Controllers\ReportController::class, 'dueAnalysis'])->name('admin.reports.due_analysis');
    });
});
