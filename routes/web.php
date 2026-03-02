<?php

use App\Livewire\Auth\Login;
use Illuminate\Support\Facades\Route;

// This makes the Login page your home page
Route::get('/', Login::class)->name('login');

// This creates the dashboard route
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');


use App\Livewire\Auth\Register;

Route::get('/register', Register::class)->name('register');


use Illuminate\Support\Facades\Auth;

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');
