<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// homepage
Route::get('/', [PublicController::class, 'homepage'])->name('homepage');

// indice di tutti gli annunci
Route::get('/annunci', [ArticleController::class, 'index'])->name('article.index');

// inserimento annuncio (protetta dal middleware auth nel controller)
Route::get('/annunci/crea', [ArticleController::class, 'create'])->name('article.create');

// annunci dell'utente loggato (protetta dal middleware auth nel controller)
Route::get('/annunci/miei', [ArticleController::class, 'mine'])->name('article.mine');

// dettaglio di un annuncio: va DOPO /annunci/crea e /annunci/miei,
// altrimenti "crea" e "miei" verrebbero presi come id di un annuncio
Route::get('/annunci/{article}', [ArticleController::class, 'show'])->name('article.show');

// annunci di una categoria
Route::get('/categorie/{category}', [ArticleController::class, 'byCategory'])->name('article.byCategory');
