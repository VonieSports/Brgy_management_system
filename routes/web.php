<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::post('/logout', AuthController::class)->name('logout');
});
Route::livewire('/', 'pages::auth.admin.login-auth')->name('login');

Route::prefix('admin')->middleware(['auth', 'admin'])->group(function(){
    Route::livewire('/dashboard', 'pages::admin.dashboard')->name('admin.dashboard');
    Route::livewire('/profile', 'pages::admin.profile')->name('admin.profile');
    Route::livewire('/update/profile', 'pages::admin.update-profile')->name('admin.update_profile');
});