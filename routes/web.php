<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/cek-ongkir', [OrderController::class, 'cekOngkir'])->name('cekOngkir');
