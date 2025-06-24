<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// 🔐 Login Page Show (Default homepage bhi login page ho)
Route::get('/', [AuthController::class, 'index'])->name('login.index');
Route::get('/login', [AuthController::class, 'index']);

// 🔐 Login Form Submit
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// 📝 Registration Page Show
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.show');

// 📝 Registration Form Submit
Route::post('/register', [AuthController::class, 'storeRegistration'])->name('register.store');

// 🚪 Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 🏠 Dashboard (after login)
Route::get('/dashboard', function () {
    return view('home.dashboard');
})->middleware('auth')->name('dashboard');


// // 🏠 Dashboard (after login)
// Route::get('/dashboard', function () {
//     return view('master.layout');
// })->middleware('auth')->name('dashboard');

Route::get('/ticketLiat', function () {
    return view('home.Ticketlist');
})->name('TicketList');

Route::get('/E-pin generate', function () {
    return view('E-PIN.e-pin');
})->name('e-pin');
