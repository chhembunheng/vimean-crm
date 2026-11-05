<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\GeneralController;

Route::middleware(['auth', 'verified', 'abilities'])->group(function () {

    // Activity Logs
    Route::prefix('activity-logs')->name('activity-logs.')->group(function () {
        Route::get('/', [ActivityLogController::class, 'index'])->name('index');
        Route::get('/{activityLog}', [ActivityLogController::class, 'show'])->name('show');
    });

    // General AJAX routes for Properties
    Route::get('/api/properties', [GeneralController::class, 'getRooms'])->name('api.properties');
    Route::get('/api/property-details', [GeneralController::class, 'getRoomDetails'])->name('api.property-details');
    // Aliases
    Route::get('/api/rooms', [GeneralController::class, 'getRooms'])->name('api.rooms');
    Route::get('/api/room-details', [GeneralController::class, 'getRoomDetails'])->name('api.room-details');

});

require __DIR__ . '/auth.php';
require __DIR__ . '/settings.php';
require __DIR__ . '/properties.php';
require __DIR__ . '/clients.php';
require __DIR__ . '/tenancies.php';
require __DIR__ . '/leases.php';
require __DIR__ . '/billing.php';
require __DIR__ . '/payment.php';
require __DIR__ . '/services.php';
require __DIR__ . '/reports.php';
require __DIR__ . '/ajax.php';
