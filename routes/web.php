<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;

Route::get('/', function () {
    return view('landingpage');
});
Route::get('/login', function () {
    return view('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/koneksi', function () {
    return view('koneksiwa');
})->middleware(['auth', 'verified'])->name('koneksi');
Route::get('/getnumber', function () {
    return view('getnumber');
})->middleware(['auth', 'verified'])->name('getnumber');
Route::get('/sendmessages', function () {
    return view('sendmessages');
})->middleware(['auth', 'verified'])->name('sendmessages');
Route::get('/history', function () {
    return view('history');
})->middleware(['auth', 'verified'])->name('history');
Route::get('/subscription', function () {
    return view('subscription');
})->middleware(['auth', 'verified'])->name('subscription');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ROUTE KHUSUS SUPER ADMIN
// Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
//     Route::get('/users', [UsersController::class, 'user'])->name('admin.users');
//     // Route::get('/users/create', [UserController::class, 'create'])->name('admin.users.create');
//     // Route::post('/users', [UserController::class, 'store'])->name('admin.users.store');
//     // Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
//     // Route::put('/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
// });

Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('users', UsersController::class);
});

require __DIR__ . '/auth.php';
