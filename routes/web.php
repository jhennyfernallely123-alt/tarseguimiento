<?php

use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/nosotros', [PageController::class, 'about'])->name('about');
Route::get('/servicios', [PageController::class, 'services'])->name('services');
Route::get('/contacto', [ContactController::class, 'show'])->name('contact');
Route::post('/contacto', [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/privacidad', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terminos', [PageController::class, 'terms'])->name('terms');
