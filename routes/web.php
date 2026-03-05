<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClimbingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->group(function () {
    // Login
    Route::get('/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'login'])->name('admin.login.submit');

    // Protected Area
    Route::middleware('auth:admin')->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');

    });
});

use App\Http\Controllers\TicketCounterController;

Route::prefix('ticket-counter')->group(function () {

    // Login
    Route::get('/login', [TicketCounterController::class, 'showLogin'])->name('ticket.login');
    Route::post('/login', [TicketCounterController::class, 'login'])->name('ticket.login.post');

    // Logout
    Route::post('/logout', [TicketCounterController::class, 'logout'])->name('ticket.logout');

    // Protected Route
    Route::middleware('auth:ticket_counter')->group(function () {

        Route::get('/dashboard', [TicketCounterController::class, 'dashboard'])
            ->name('ticket.dashboard');

    });

    Route::patch('/climbing/{id}/finish', [TicketCounterController::class, 'finish'])
    ->name('climbing.finish');

});


Route::prefix('climbing')->group(function () {

    // FORM DOMESTIK
    Route::get('/domestic', [ClimbingController::class, 'createDomestic'])
        ->name('climbing.domestic');

    Route::post('/domestic', [ClimbingController::class, 'storeDomestic'])
        ->name('climbing.domestic.store');

    // FORM MANCANEGARA
    Route::get('/foreign', [ClimbingController::class, 'createForeign'])
        ->name('climbing.foreign');

    Route::post('/foreign', [ClimbingController::class, 'storeForeign'])
        ->name('climbing.foreign.store');
});