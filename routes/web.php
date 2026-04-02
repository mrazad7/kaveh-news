<?php

use App\Http\Controllers\Controller;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/',[PostController::class, 'index'])->name('index');

// Auth Routes

Route::get('/sign-up', [UserController::class , 'getSignUp'])->name('getSignUp');   // Get Methods
Route::get('/sign-in', [UserController::class , 'getSignIn'])->name('login');

Route::post('/sign-up' , [UserController::class , 'signUp'])->name('signUp');  // Post Methods
Route::post('/sign-in' , [UserController::class, 'signIn'])->name('signIn');

Route::get('/signOut' , [UserController::class, 'signOut'])->name('signOut');


// News Feed Route 

Route::get('/news', [PostController::class, 'news'])->name('news');
Route::get('/add-news' ,[PostController::class, 'addNewPostGet'])->name('addNewPostGet');
Route::post('add-news', [PostController::class, 'addNewNews'])->name('addNewNews');

// Single news Route

Route::get('/news/{id}' , [PostController::class, 'single'])->name('single')->middleware('auth');

// About Route

Route::get('/about',[PostController::class , 'about'])->name('about');


