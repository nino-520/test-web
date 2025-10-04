<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


// qiushawa
Route::get('/qiushawa', function () {
    return Inertia::render('Qiushawa');
})->name('qiushawa');


// kuanyu
Route::get('/kuanyu', function () {
    return Inertia::render('Kuanyu');
})->name('kuanyu');

// chi
Route::get('/chi', function () {
    return Inertia::render('Chi');
})->name('chi');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
