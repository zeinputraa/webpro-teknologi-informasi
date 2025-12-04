<?php

use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\VariantController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
});

// halaman login
Route::get('/login', [SiteController::class, 'showLogin'])->name('login');

// proses login
Route::post('/auth', [SiteController::class, 'auth'])->name('auth');

// logout (simple closure)
Route::get('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');

// group routes yang butuh autentikasi
Route::middleware('auth')->group(function () {
    Route::resource('products', ProductController::class);
    Route::resource('variants', VariantController::class);
});
