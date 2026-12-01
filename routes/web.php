<?php

declare(strict_types=1);

use App\Http\Controllers\AHPController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AHPController::class, 'index'])->name('ahp.index');
Route::post('/hitung', [AHPController::class, 'hitung'])->name('ahp.hitung');
