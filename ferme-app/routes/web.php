<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonnelController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\OperationController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('personnels', PersonnelController::class);
Route::resource('stocks', StockController::class);
Route::resource('operations', OperationController::class);
Route::resource('operations', OperationController::class);
Route::resource('stocks', StockController::class);
