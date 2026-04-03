<?php

use App\Http\Controllers\AbsenController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/login', [AuthController::class,'index']);
Route::post('/login', [AuthController::class,'login']);

Route::get('/register', [AuthController::class,'create']);
Route::post('/register', [AuthController::class,'store']);

Route::post('/logout', [AuthController::class,'logout'])->name('logout')->middleware('auth');


Route::resource('main', \App\Http\Controllers\AbsenController::class)->parameters(['main' => 'absensi']);
Route::get('/dashboard2', [AbsenController::class, 'dashboard2'])->name('main.dashboard2');
