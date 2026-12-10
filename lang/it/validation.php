<?php

// messaggi di validazione in italiano (solo le regole usate nel progetto)
return [
    'required' => 'Il campo :attribute è obbligatorio.',
    'string' => 'Il campo :attribute deve essere un testo.',
    'email' => 'Il campo :attribute deve essere un indirizzo email valido.',
    'unique' => 'Questa :attribute è già stata registrata.',
    'confirmed' => 'La conferma della :attribute non corrisponde.',
    'numeric' => 'Il campo :attribute deve essere un numero.',
    'exists' => 'La :attribute selezionata non è valida.',
    'min' => [
        'numeric' => 'Il campo :attribute deve essere almeno :min.',
        'string' => 'Il campo :attribute deve avere almeno :min caratteri.',
    ],
    'max' => [
        'numeric' => 'Il campo :attribute non può superare :max.',
        'string' => 'Il campo :attribute non può superare :max caratteri.',
    ],

    // nomi "umani" dei campi
    'attributes' => [
        'name' => 'nome',
        'email' => 'email',
        'password' => 'password',
        'title' => 'titolo',
        'description' => 'descrizione',
        'price' => 'prezzo',
        'category' => 'categoria',
    ],
];
