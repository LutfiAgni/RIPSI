<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;





Route::get('/', [LandingController::class, 'index']);
Route::get('/materi', [LandingController::class, 'materi'])->name('materi');
Route::get('/tugas', [LandingController::class, 'tugas'])->name('tugas');
