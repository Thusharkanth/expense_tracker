<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return "Laravel is working";
});

use App\Http\Controllers\ExpenseController;

Route::get('/expenses', [ExpenseController::class, 'index']);