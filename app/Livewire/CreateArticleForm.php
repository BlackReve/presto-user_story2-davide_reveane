<?php

namespace App\Livewire;

use App\Models\Article;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Component;

class CreateArticleForm extends Component
{
    // proprietà collegate ai campi del form con wire:model
    // con #[Validate] Livewire 3 valida il campo appena cambia
    #[Validate('required|min:5|max:100')]
    public $title = '';

    #[Validate('required|min:10|max:2000')]
    public $description = '';

    #[Validate('required|numeric|min:0|max:99999999')]
    public $price = '';

    #[Validate('required|exists:categories,id')]
    public $category = '';

    // l'annuncio appena creato
    public $article;

    /**
     * Messaggi di errore personalizzati.
     */
    protected function messages()
    {
        return [
            'title.required' => 'Il titolo è obbligatorio',
            'title.min' => 'Il titolo deve avere almeno :min caratteri',
            'title.max' => 'Il titolo può avere al massimo :max caratteri',
            'description.required' => 'La descrizione è obbligatoria',
            'description.min' => 'La descrizione deve avere almeno :min caratteri',
            'description.max' => 'La descrizione può avere al massimo :max caratteri',
            'price.required' => 'Il prezzo è obbligatorio',
            'price.numeric' => 'Il prezzo deve essere un numero',
            'price.min' => 'Il prezzo non può essere negativo',
            'price.max' => 'Il prezzo è troppo alto',
            'category.required' => 'Scegli una categoria',
            'category.exists' => 'La categoria scelta non esiste',
        ];
    }

    /**
     * Salva il nuovo annuncio collegandolo all'utente loggato e alla categoria scelta.
     */
    public function store()
    {
        // se qualcosa non va si ferma qui e mostra gli errori nel form
        $this->validate();

        // creo l'annuncio passando dalla relazione: user_id viene compilato in automatico
        $this->article = Auth::user()->articles()->create([
            'title' => $this->title,
            'description' => $this->description,
            'price' => $this->price,
            'category_id' => $this->category,
        ]);

        // messaggio di conferma
        session()->flash('success', 'Annuncio "'.$this->article->title.'" inserito correttamente!');

        // svuoto il form
        $this->cleanForm();

        // avviso la pagina: il browser risale fino al messaggio di conferma
        $this->dispatch('article-created');
    }

    /**
     * Svuota i campi del form dopo il salvataggio.
     */
    protected function cleanForm()
    {
        $this->reset(['title', 'description', 'price', 'category']);
    }

    public function render()
    {
        return view('livewire.create-article-form');
    }
}
