<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Properties\PropertyController;
use App\Http\Controllers\Properties\FloorController;
use App\Http\Controllers\Properties\PropertyTypeController;
use App\Http\Controllers\Properties\PropertyStatusController;
use App\Http\Controllers\Properties\PropertyPricingController;

Route::group(['prefix' => 'properties', 'as' => 'properties.', 'middleware' => ['auth', 'verified', 'abilities']], function () {

    // Properties / Units List
    Route::prefix('list')->name('list.')->group(function () {
        Route::get('/', [PropertyController::class, 'index'])->name('index');
        Route::match(['get', 'post'], '/add', [PropertyController::class, 'add'])->name('add');
        Route::match(['get', 'post'], '/{id}/edit', [PropertyController::class, 'edit'])->name('edit');
        Route::delete('/{id}/delete', [PropertyController::class, 'delete'])->name('delete');
    });

    // New Tenancy / Move-In
    Route::get('/check-in', [PropertyController::class, 'checkIn'])->name('check-in');
    Route::post('/{id}/check-in', [PropertyController::class, 'processCheckIn'])->name('process-check-in');

    // Floors, Towers & Zones
    Route::prefix('floor')->name('floor.')->group(function () {
        Route::get('/', [FloorController::class, 'index'])->name('index');
        Route::match(['get', 'post'], '/add', [FloorController::class, 'add'])->name('add');
        Route::match(['get', 'post'], '/{id}/edit', [FloorController::class, 'edit'])->name('edit');
        Route::delete('/{id}/delete', [FloorController::class, 'delete'])->name('delete');
    });

    // Property Types (Condo, Villa, Borey, Land, Office)
    Route::prefix('type')->name('type.')->group(function () {
        Route::get('/', [PropertyTypeController::class, 'index'])->name('index');
        Route::match(['get', 'post'], '/add', [PropertyTypeController::class, 'add'])->name('add');
        Route::match(['get', 'post'], '/{id}/edit', [PropertyTypeController::class, 'edit'])->name('edit');
        Route::delete('/{id}/delete', [PropertyTypeController::class, 'delete'])->name('delete');
    });

    // Listing Statuses (Available, Reserved, Rented, Sold)
    Route::prefix('status')->name('status.')->group(function () {
        Route::get('/', [PropertyStatusController::class, 'index'])->name('index');
        Route::match(['get', 'post'], '/add', [PropertyStatusController::class, 'add'])->name('add');
        Route::match(['get', 'post'], '/{id}/edit', [PropertyStatusController::class, 'edit'])->name('edit');
        Route::delete('/{id}/delete', [PropertyStatusController::class, 'delete'])->name('delete');
    });

    // Benchmark Pricing & Rental Rates
    Route::prefix('pricing')->name('pricing.')->group(function () {
        Route::get('/', [PropertyPricingController::class, 'index'])->name('index');
        Route::match(['get', 'post'], '/add', [PropertyPricingController::class, 'add'])->name('add');
        Route::match(['get', 'post'], '/{id}/edit', [PropertyPricingController::class, 'edit'])->name('edit');
        Route::delete('/{id}/delete', [PropertyPricingController::class, 'delete'])->name('delete');
    });
});

// Backward compatibility redirect from legacy /rooms URL to /properties
Route::get('/rooms/{any?}', function ($any = '') {
    return redirect('/properties/' . $any, 301);
})->where('any', '.*')->middleware(['auth']);
