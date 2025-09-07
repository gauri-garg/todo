<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;


Route::get('/', function () {
    return redirect('/signup');
});

Route::get('/home', [HomeController::class, 'home'])
    ->name('home')
    ->middleware('auth');
 Route::post('/home', [HomeController::class, 'posthome'])
    ->name('posthome')
    ->middleware('auth');
Route::get('/new', [HomeController::class, 'getnew'])->name('getnew');
Route::post('/new', [HomeController::class, 'postnew'])->name('postnew');
Route::post('/delete/{id}', [HomeController::class, 'postdelete'])->name('postdelete');

Route::get('/signup', [AuthController::class, 'getSignup'])->name('signup');
Route::post('/signup', [AuthController::class, 'postSignup'])->name('postSignup');
Route::get('/login', [AuthController::class, 'getLogin'])->name('login');
Route::post('/login', [AuthController::class, 'postLogin'])->name('postLogin');
Route::post('/logout', function () {
    Auth::logout();
    return redirect()->route('login');
})->name('logout');
