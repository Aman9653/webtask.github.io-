<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('about');
});

// --- UI only (no backend) ---
Route::view('/about', 'about.about')->name('about');
Route::view('/signin', 'auth.signin')->name('signin');
Route::view('/signup', 'auth.signup')->name('signup');

// Optional placeholder routes (you can wire later)
Route::view('/faq', 'about'); // temporary
Route::view('/blog', 'about'); // temporary
