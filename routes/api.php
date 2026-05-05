<?php

use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function() {
    Route::prefix('user')->name('user.')->group(function() {
       Route::get('/')->name('index');
    });
});
