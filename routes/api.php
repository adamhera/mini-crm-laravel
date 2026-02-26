<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\AssignmentController;

Route::middleware(['auth:sanctum'])->group(function () {

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

 
    Route::get('/leads', [LeadController::class, 'index']);

    Route::middleware(['admin'])->group(function () {
        
        Route::post('/leads', [LeadController::class, 'store']);
        
        Route::post('/leads/seed', [LeadController::class, 'seed']);

        Route::post('/leads/{lead}/assign', [AssignmentController::class, 'assignSingle']);
        
        Route::post('/leads/bulk-assign', [AssignmentController::class, 'bulkAssign']);
    });
});