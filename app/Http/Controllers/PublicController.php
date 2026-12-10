<?php

namespace App\Http\Controllers;

use App\Models\Article;

class PublicController extends Controller
{
    /**
     * Homepage: gli ultimi 6 annunci, dal più recente.
     */
    public function homepage()
    {
        $articles = Article::with('category')->latest()->take(6)->get();

        return view('welcome', compact('articles'));
    }
}
