<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlayerController;

Route::get('/', function () {
    return view('home');
});

/* CAN USE PARAMETERS BASE ON THE URI (/teejay) */
// Route::get('/{username}', function ($username) {
//     return 'Hello ' . $username;
// });

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/login', function (){
    return view('auth_pages.login');
});

Route::get('/signup', function () {
    return view('auth_pages.sign_up');
});

Route::get('/players', [PlayerController::class, 'index'])->name('players.index');
Route::get('/player/create', [PlayerController::class, 'create'])->name('player.create');
Route::get('/player/{id}', [PlayerController::class, 'show'])->name('player.show');
Route::post('/players', [PlayerController::class, 'store'])->name('players.create');
Route::delete('/player/{id}', [PlayerController::class, 'destroy'])->name('player.destroy');