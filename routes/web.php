<?php

use App\Http\Controllers\WaitlistController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WaitlistController::class, 'landing'])->name('landing');
Route::post('/waitlist', [WaitlistController::class, 'store'])
    ->middleware('throttle:30,1')
    ->name('waitlist.store');

Route::get('/admin/waitlist', [WaitlistController::class, 'adminIndex'])->name('admin.waitlist');
Route::get('/admin/waitlist.csv', [WaitlistController::class, 'adminCsv'])->name('admin.waitlist.csv');
