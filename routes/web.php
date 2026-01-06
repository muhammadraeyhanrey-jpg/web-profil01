<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| LOGIN (BEBAS DIAKSES)
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');

/*
|--------------------------------------------------------------------------
| HALAMAN YANG WAJIB LOGIN
|--------------------------------------------------------------------------
*/
Route::middleware('simpleauth')->group(function () {

    Route::get('/', function () {
        return view('index');
    })->name('home');

    Route::get('/resume', function () {
        return view('resume');
    })->name('resume');

    Route::get('/projects', function () {
        return view('projects');
    })->name('projects');

    Route::get('/contact', function () {
        return view('contact');
    })->name('contact');

    Route::post('/send-wa', [ContactController::class, 'send'])->name('send.wa');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
