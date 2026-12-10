<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// homepage
Route::get('/', [PublicController::class, 'homepage'])->name('homepage');

// inserimento annuncio (protetta dal middleware auth nel controller)
Route::get('/annunci/crea', [ArticleController::class, 'create'])->name('article.create');

// annunci dell'utente loggato (protetta dal middleware auth nel controller)
Route::get('/annunci/miei', [ArticleController::class, 'mine'])->name('article.mine');
