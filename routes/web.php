<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Menggunakan Route::resource untuk otomatisasi rute CRUD [cite: 257]
Route::resource('students', StudentController::class);

// Rute untuk mengamankan halaman dashboard dengan middleware auth [cite: 343, 347]
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');