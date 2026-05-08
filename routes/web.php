<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return redirect('/formmahasiswa');
});

Route::get('/formmahasiswa', [MahasiswaController::class, 'formmahasiswa']);

Route::post('/simpanmahasiswa', [MahasiswaController::class, 'simpanmahasiswa']);

Route::get('/tampilmahasiswa', [MahasiswaController::class, 'tampilmahasiswa']);
