<?php

use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;

// all /customer routes
Route::prefix('customer')->group(function () {
    Route::controller(CustomerController::class)->group(function () {
        Route::get('/', 'index');
        Route::get('/create', 'create');
        Route::get('/edit/{id}', 'edit');

        Route::post('/create', 'store');
        Route::patch('/edit/{id}', 'update');
        Route::delete('/delete/{id}', 'destroy');
    });
});
