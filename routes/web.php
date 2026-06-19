<?php

use Illuminate\Support\Facades\Route;
use App\Models\Category;
use App\Http\Controllers\Auth\FirebaseAuthController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\OrderController;

// Route Halaman Utama
Route::get('/', function () {
    $categories = Category::with('items')->get();
    return view('welcome', compact('categories'));
});

// Route Auth Manual (Email & Password)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute Pemesanan (Hanya bisa diakses kalau sudah Login)
Route::middleware('auth')->group(function () {
    Route::get('/sewa/{id}', [OrderController::class, 'showForm']);
    Route::post('/sewa/{id}', [OrderController::class, 'prosesOrder']);
});

// Route Auth Firebase (Google)
Route::post('/api/auth/firebase-verify', [FirebaseAuthController::class, 'verifyToken']);