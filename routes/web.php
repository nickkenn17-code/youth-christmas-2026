<?php

use App\Http\Controllers\ChristmasController;
use App\Http\Controllers\RsvpController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ChristmasController::class, 'index'])->name('christmas.index');
Route::get('/christmas', [ChristmasController::class, 'index'])->name('christmas.alias');

Route::post('/rsvp', [RsvpController::class, 'store'])->name('rsvp.store');
