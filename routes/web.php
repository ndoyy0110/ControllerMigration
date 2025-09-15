<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Praktikum;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/coba', function () {
    return view('about', [
        'name' => 'Sendi',
        'kelas' => 'TRPL A2'
        ] );
});


Route::get('/home', function () {
    return view('home');
});

Route::get('/praktikum', [Praktikum::class, 'index'])->name('praktikum.index');

// Route::get('/coba', function () {
//     return view('coba');
// });