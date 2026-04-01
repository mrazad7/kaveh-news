<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/',[PostController::class, 'index']);

// Auth Routes

Route::get('/sign-up', [UserController::class , 'getSignUp'])->name('getSignUp');   // Get Methods
Route::get('/sign-in', [UserController::class , 'getSignIn'])->name('getSignIn');

Route::post('/sign-up', [UserController::class , 'signUp'])->name('signUp');  // Post Methods


