<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Models\Post;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {

    Route::get('/', function () {
        return view('home');
    });

    Route::get('/login', function () {
        return view('login');
    })->name('login');

    Route::get('/register', function () {
        return view('register');
    });

    Route::post('/register', [UserController::class, 'register']);

    Route::post('/login', [UserController::class, 'login']);

});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [UserController::class, 'logout']);

    Route::get('/dashboard', function () {
        $posts = auth()->user()->usersPosts()->latest()->get();
        // $posts = Post::where('user_id', auth()->id())->get();
        return view('dashboard',['posts'=> $posts]);
    });

    Route::post('/blogs', [PostController::class, 'createPost']);

});