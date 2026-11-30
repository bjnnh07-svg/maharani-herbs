<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HerbController;

Route::get('/', [HerbController::class, 'index'])->name('home');
Route::post('/review', [HerbController::class, 'storeReview'])->name('review.store');
Route::post('/inquiry', [HerbController::class, 'storeInquiry'])->name('inquiry.store');
