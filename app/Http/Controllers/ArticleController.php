<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ArticleController extends Controller implements HasMiddleware
{
    /**
     * Middleware del controller: solo gli utenti loggati possono inserire e gestire i propri annunci.
     */
    public static function middleware(): array
    {
        return [
            new Middleware('auth', only: ['create', 'mine']),
        ];
    }

    /**
     * Pagina "inserisci annuncio": il form vero e proprio è il componente Livewire.
     */
    public function create()
    {
        return view('article.create');
    }

    /**
     * Pagina "I miei annunci": lista degli annunci dell'utente loggato (componente Livewire).
     */
    public function mine()
    {
        return view('article.mine');
    }
}
