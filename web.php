<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController; // Make sure this is present

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Home page route
Route::get('/', function () {
    return view('welcome');
}); // The semicolon was missing here

Route::get("register", [AuthController::class, 'register'])->name('register');
Route::post("register", [AuthController::class, 'registerUser']) -> name('register.user');

Route::get("login", [AuthController::class, 'login'])->name('login');
Route::post("login", [AuthController::class, 'loginUser']) -> name('login.user');

Route::get("dashboard", function() {
    return view('dashboard');
})->name('dashboard')->middleware('auth');