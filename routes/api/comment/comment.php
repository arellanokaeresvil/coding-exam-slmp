<?php

use App\Http\Controllers\Comment\CommentController;
use Illuminate\Support\Facades\Route;

Route::controller(CommentController::class)->group(function (){

    Route::post('/comments', 'store')->name('strore');

});