<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\HotelRequestController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('admin/dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // User List
    Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::get('/users/roles', [UserController::class, 'roles'])->name('admin.users.roles');
    Route::get('/users/list', [UserController::class, 'list'])->name('admin.users.list'); 
    Route::post('/users', [UserController::class, 'store'])->name('admin.users.store');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');

    // request List
    Route::get('/hotelRequest', [UserController::class, 'index'])->name('admin.hotelRequest.index');
    Route::get('/hotelRequest/roles', [UserController::class, 'roles'])->name('admin.hotelRequest.roles');
    Route::get('/hotelRequest/list', [UserController::class, 'list'])->name('admin.hotelRequest.list'); 
    Route::post('/hotelRequest', [UserController::class, 'store'])->name('admin.hotelRequest.store');
    Route::get('/hotelRequest/{id}/edit', [UserController::class, 'edit'])->name('admin.hotelRequest.edit');
    Route::put('/hotelRequest/{id}', [UserController::class, 'update'])->name('admin.hotelRequest.update');
    Route::delete('/hotelRequest/{id}', [UserController::class, 'destroy'])->name('admin.hotelRequest.destroy');


});
Route::get('/hotel-request', [HotelRequestController::class, 'index'])->name('hotel.request');
Route::post('/hotel-request', [HotelRequestController::class, 'store'])->name('hotel.request.submit');

require __DIR__.'/auth.php';

