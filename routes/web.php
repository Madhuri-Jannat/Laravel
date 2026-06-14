<?php

use App\Http\Controllers\frontendController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});
Route::get('/',[frontendController::class,'home']);
Route::get('/about',[frontendController::class,'about']);
