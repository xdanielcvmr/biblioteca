<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\GenderController;

Route::get('/books', [BookController::class, 'index'])->name('books.index');

Route::get('/books/create', [BookController::class, 'create'])->name('books.create');

Route::get('/books/{id}', [BookController::class, 'show'])->name('books.show');

Route::get('/books/edit/{id}', [BookController::class, 'edit'])->name('books.edit');

Route::post('/books', [BookController::class, 'store'])->name('books.store');

Route::put('/books/{id}', [BookController::class, 'update'])->name('books.update');

Route::get('/books/{id}/delete', [BookController::class, 'destroyView'])->name('books.destroy.view');

Route::delete('/books/{id}', [BookController::class, 'destroy'])->name('books.destroy');

// --------------------------------------------------------------------------------------------------

Route::get('/genders', [GenderController::class, 'index'])->name('genders.index');

Route::get('/genders/create', [GenderController::class, 'create'])->name('genders.create');

Route::get('/genders/{id}', [GenderController::class, 'show'])->name('genders.show');

Route::get('/genders/{id}/edit', [GenderController::class, 'edit'])->name('genders.edit');

Route::post('/genders', [GenderController::class, 'store'])->name('genders.store');

Route::put('/genders/{id}', [GenderController::class, 'update'])->name('genders.update');

Route::get('/genders/{id}/delete', [GenderController::class, 'destroyView'])->name('genders.destroy.view');

Route::delete('/genders/{id}', [GenderController::class, 'destroy'])->name('genders.destroy');