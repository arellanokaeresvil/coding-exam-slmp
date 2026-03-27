<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::controller(AuthController::class)->group(function (){

    Route::post('/login', 'login')->name('login');
   Route::post('/register', 'register')->name('register');
    Route::post('/logout', 'logout')->middleware('auth:sanctum')->name('user.logout');
    Route::get('/auth_user', 'authUser')->middleware('auth:sanctum')->name('user.auth_show');

});

Route::get('/', function () {
    return 'API reached';
});