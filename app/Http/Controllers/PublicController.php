<?php

namespace App\Http\Controllers;

class PublicController extends Controller
{
    /**
     * Homepage del sito.
     */
    public function homepage()
    {
        return view('welcome');
    }
}
