<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/contact/all/{id}', [ContactController::class, 'showOneMessage'])->name('one.message');
Route::get('/contact/all/{id}/update', [ContactController::class, 'updateMessage'])->name('contact.update');
Route::post('/contact/all/{id}/update', [ContactController::class, 'updateMessageSubmit'])->name('contact.update.submit');
Route::get('/contact/all/{id}/delete', [ContactController::class, 'delete'])->name('delete');
Route::get('/contact/all', [ContactController::class, 'allData'])->name('contact.all');
Route::post('/contact/submit', [ContactController::class, 'submit'])->name('contact.submit');
