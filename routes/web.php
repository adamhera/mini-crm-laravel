<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeadController;

// Redirect home to login or dashboard
Route::get('/', function () {
    return redirect()->route('login');
});

// Import the auth routes we just fixed
require __DIR__.'/auth.php';

// Protected Dashboard 
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [LeadController::class, 'dashboard'])->name('dashboard');
});