<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/reports', [ReportsController::class, 'index'])->name('reports.index');

    Route::resource('clients', ClientController::class)->except(['destroy']);
    Route::delete('/clients/{client}', [ClientController::class, 'destroy'])
        ->middleware('admin')
        ->name('clients.destroy');

    Route::resource('invoices', InvoiceController::class)->except(['destroy']);
    Route::delete('/invoices/{invoice}', [InvoiceController::class, 'destroy'])
        ->middleware('admin')
        ->name('invoices.destroy');

    Route::post('/invoices/{invoice}/payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('/invoices/{invoice}/download-pdf', [InvoiceController::class, 'downloadPdf'])->name('invoices.downloadPdf');
});

require __DIR__.'/auth.php';