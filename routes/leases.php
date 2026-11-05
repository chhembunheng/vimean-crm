<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeaseController;

Route::group(['prefix' => 'leases', 'as' => 'leases.', 'middleware' => ['auth', 'verified', 'abilities']], function () {

    // Lease Handover & Move-Out
    Route::prefix('checkout')->name('leases.')->group(function () {
        Route::get('/', [LeaseController::class, 'index'])->name('index');
        Route::match(['get', 'post'], '/{id}/edit', [LeaseController::class, 'edit'])->name('edit');
        Route::delete('/{id}/delete', [LeaseController::class, 'delete'])->name('delete');
    });

    // Invoices & Settlement
    Route::prefix('invoice')->name('invoice.')->group(function () {
        Route::get('/{id}', [LeaseController::class, 'showInvoice'])->name('show');
        Route::get('/{id}/print', [LeaseController::class, 'printInvoice'])->name('print');
    });

    // Payments
    Route::prefix('payment')->name('payment.')->group(function () {
        Route::match(['get', 'post'], '/{id}/process', [LeaseController::class, 'processPayment'])->name('process');
    });
});

// Backward compatibility redirect from legacy /checkout URL to /leases
Route::get('/checkout/{any?}', function ($any = '') {
    return redirect('/leases/' . $any, 301);
})->where('any', '.*')->middleware(['auth']);
