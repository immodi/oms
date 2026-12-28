<?php

use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;

// all /customer routes
Route::prefix('customer')->name('customer.')->group(function () {
    Route::controller(CustomerController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::get('/edit/{id}', 'edit')->name('edit');

        Route::post('/create', 'store');
        Route::patch('/edit/{id}', 'update');
        Route::delete('/delete/{id}', 'destroy');
    });
});
