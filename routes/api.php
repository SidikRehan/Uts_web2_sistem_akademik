<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaApi;
use App\Http\Controllers\AuthController; 

// Tambahkan ->names('api.mahasiswa') agar namanya tidak bentrok dengan web.php
Route::apiResource('mahasiswa', MahasiswaApi::class)->names('api.mahasiswa');