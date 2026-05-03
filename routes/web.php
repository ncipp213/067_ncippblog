<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/profile', function () {
    return view('profile');
});

Route::get('/articles', function () {
    return view('articles');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::resource('articles', ArticleController::class);

Route::resource('contacts', ContactController::class)->except(['create', 'edit', 'update']);
Route::get('/contact', [PageController::class, 'contact'])->name('contact.form');
Route::post('/contact/submit', [ContactController::class, 'store'])->name('contact.store');
Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');
Route::get('/contacts/{id}', [ContactController::class, 'show'])->name('contacts.show');
Route::delete('/contacts/{id}', [ContactController::class, 'destroy'])->name('contacts.destroy');