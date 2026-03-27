<?php

use App\Http\Controllers\Post\PostController;
use Illuminate\Support\Facades\Route;

Route::controller(PostController::class)->prefix('posts')->group(function () {
     Route::get('restore/{id}', 'restore');
});
Route::apiResource('posts',PostController::class);