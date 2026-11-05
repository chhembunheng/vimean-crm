<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Reports\DailyReportController;
use App\Http\Controllers\Reports\MonthlyReportController;
use App\Http\Controllers\Reports\ClientReportController;

Route::group(['prefix' => 'reports', 'as' => 'reports.', 'middleware' => ['auth', 'verified', 'abilities']], function () {

    // Daily Collections Report
    Route::prefix('daily')->name('daily.')->group(function () {
        Route::get('/', [DailyReportController::class, 'index'])->name('index');
        Route::get('/print', [DailyReportController::class, 'print'])->name('print');
    });

    // Monthly Rental Yield & Revenue Report
    Route::prefix('monthly')->name('monthly.')->group(function () {
        Route::get('/', [MonthlyReportController::class, 'index'])->name('index');
        Route::get('/print', [MonthlyReportController::class, 'print'])->name('print');
    });

    // Client & Tenant Directory Report
    Route::prefix('clients')->name('guest.')->group(function () {
        Route::get('/', [ClientReportController::class, 'index'])->name('index');
        Route::get('/print', [ClientReportController::class, 'print'])->name('print');
    });

    // FPCS Foreigner Registration Report (Cambodia Immigration & Police Compliance)
    Route::prefix('fpcs')->name('fpcs.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Reports\FPCSReportController::class, 'index'])->name('index');
        Route::get('/export', [\App\Http\Controllers\Reports\FPCSReportController::class, 'export'])->name('export');
        Route::get('/print', [\App\Http\Controllers\Reports\FPCSReportController::class, 'print'])->name('print');
    });
});

// Backward compatibility redirect for legacy /reports/guest
Route::get('/reports/guest/{any?}', function ($any = '') {
    return redirect('/reports/clients/' . $any, 301);
})->where('any', '.*')->middleware(['auth']);
