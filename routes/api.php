<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\PeminjamanController;
use Illuminate\Support\Facades\Route;

Route::get('/Apipenjualan', [PenjualanController::class, 'listData']);

Route::controller(PeminjamanController::class)->group(function () {
    Route::get('/inner', 'apiInner');
    Route::get('/left', 'apiLeft');
    Route::get('/right', 'apiRight');
    Route::get('/aktif', 'apiAktif');
    Route::get('/jumlah', 'apiJumlah');
});
