<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::middleware('guest')->group(function () {    
Route::get('/', function () {
    return view('home');
});
Route::get('/loginPage', function () {
    return view('login');
});

Route::post('/register' , [UserController::class, 'register']);
Route::post('/login' , [UserController::class, 'login']);

});




Route::middleware('auth')->group(function () {
    Route::post('/logout' , [UserController::class, 'logout']);

    Route::get('/dashboard', function () {
        return view('dashboard'); });


});



