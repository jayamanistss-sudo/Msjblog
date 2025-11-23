<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\UserAuth;
use Illuminate\Support\Facades\Route;

Route::get('/', [UserAuth::class, "index"]);

Route::post('webuser/login', [UserAuth::class, "Login"]);
Route::post('webuser/register', [UserAuth::class, "Register"]);

Route::middleware(['authcheck'])->group(function () {
    Route::get('dashboard', [UserAuth::class, "dashboard"]);
    Route::get('/post/{id}', [PostController::class,'PostDetials'])->where('id','[0-9]+');
});
