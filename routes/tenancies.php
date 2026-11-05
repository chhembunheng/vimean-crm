<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Tenancies\WalkInTenancyController;
use App\Http\Controllers\Tenancies\ActiveTenancyController;
use App\Http\Controllers\Tenancies\ExtendTenancyController;
use App\Http\Controllers\Tenancies\VoidTenancyController;
use App\Http\Controllers\LeaseController;

Route::group(['prefix' => 'tenancies', 'as' => 'checkin.', 'middleware' => ['auth', 'verified', 'abilities']], function () {

    // Tenancy & Booking Agreements
    Route::prefix('walkin')->name('walkin.')->group(function () {
        Route::get('/', [WalkInTenancyController::class, 'index'])->name('index');
        Route::get('/available-rooms', [WalkInTenancyController::class, 'getAvailableRooms'])->name('available-rooms');
        Route::match(['get', 'post'], '/add', [WalkInTenancyController::class, 'add'])->name('add');
        Route::match(['get', 'post'], '/{id}/edit', [WalkInTenancyController::class, 'edit'])->name('edit');
        Route::post('/{id}/cancel', [WalkInTenancyController::class, 'cancel'])->name('cancel');
        Route::delete('/{id}/delete', [WalkInTenancyController::class, 'delete'])->name('delete');
    });

    // Active Tenancies (Occupied)
    Route::prefix('staying')->name('staying.')->group(function () {
        Route::get('/', [ActiveTenancyController::class, 'index'])->name('index');
        Route::post('/{id}/check-out', [ActiveTenancyController::class, 'checkOut'])->name('check-out');
    });

    // Renew & Extend Lease
    Route::prefix('extend')->name('extend.')->group(function () {
        Route::get('/', [ExtendTenancyController::class, 'index'])->name('index');
        Route::match(['get', 'post'], '/{id}/edit', [ExtendTenancyController::class, 'edit'])->name('edit');
    });

    // Void / Cancelled Agreements
    Route::prefix('void-stay')->name('void-stay.')->group(function () {
        Route::get('/', [VoidTenancyController::class, 'index'])->name('index');
    });
});

// Backward compatibility redirect from legacy /checkin URL to /tenancies
Route::get('/checkin/{any?}', function ($any = '') {
    return redirect('/tenancies/' . $any, 301);
})->where('any', '.*')->middleware(['auth']);
