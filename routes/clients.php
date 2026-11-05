<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Clients\ClientController;
use App\Http\Controllers\Clients\ClientStayHistoryController;

Route::group(['prefix' => 'clients', 'as' => 'clients.', 'middleware' => ['auth', 'verified', 'abilities']], function () {

    // Clients, Buyers & Leads Directory
    Route::prefix('list')->name('list.')->group(function () {
        Route::get('/', [ClientController::class, 'index'])->name('index');
        Route::match(['get', 'post'], '/add', [ClientController::class, 'add'])->name('add');
        Route::match(['get', 'post'], '/{id}/edit', [ClientController::class, 'edit'])->name('edit');
        Route::get('/{id}/show', [ClientController::class, 'show'])->name('show');
        Route::delete('/{id}/delete', [ClientController::class, 'delete'])->name('delete');
        Route::match(['get', 'post'], '/{id}/blacklist', [ClientController::class, 'toggleBlacklist'])->name('blacklist');
        Route::match(['get', 'post'], '/{id}/notes', [ClientController::class, 'updateNotes'])->name('notes');
    });

    // Client Tenancy & Transaction History
    Route::prefix('stay-history')->name('stay-history.')->group(function () {
        Route::get('/{guestId}', [ClientStayHistoryController::class, 'index'])->name('index');
    });

});

// Backward compatibility redirect from legacy /guests URL to /clients
Route::get('/guests/{any?}', function ($any = '') {
    return redirect('/clients/' . $any, 301);
})->where('any', '.*')->middleware(['auth']);
