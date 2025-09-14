<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\connectController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/connec', [connectController::class, 'connect'])->name('connec');
Route::post('/sellConnect', [connectController::class, 'sellConnect'])->name('sellConnect');


Route::get('/fetch-book-data-connect', [connectController::class, 'fetchData'])->name('fetch.book.data');
Route::get('/fetch-connect-books', [connectController::class, 'fetchBooks'])->name('fetch.books');
Route::get('/connectSell', function () {
    return view('connectSell');
})->middleware(['auth', 'verified'])->name('connectSell');




Route::get( '/data', [connectController::class,'data'])->middleware(['auth', 'verified'])->name('data');
Route::get( '/dextarSet', [connectController::class,'dextarSet'])->middleware(['auth', 'verified'])->name('dextarSet');


// Route::get('/dextarAdd', [connectController::class,'dextarAddPage'])->middleware(['auth', 'verified'])->name('dextarAdd');
Route::get('/dextarAdd', function () {
    return view('dextarAdd');
})->middleware(['auth', 'verified'])->name('dextarAdd');

Route::get('/dextarSell', function () {
    return view('dextarSell');
})->middleware(['auth', 'verified'])->name('dextarSell');
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/test', function () {
    return view('test');
})->middleware(['auth', 'verified'])->name('test');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});




Route::get('/fetch-book-data', [BookController::class, 'fetchData'])->name('fetch.book.data');
Route::get('/fetch-books', [BookController::class, 'fetchBooks'])->name('fetch.books');
Route::post('/dextarAdds', [BookController::class, 'addBook'])->name('dextarAdds');
Route::post('/dextarsells', [BookController::class, 'sellBook'])->name('dextarsells');
require __DIR__.'/auth.php';
