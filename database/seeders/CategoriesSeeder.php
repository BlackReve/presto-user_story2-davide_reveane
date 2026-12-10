<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategoriesSeeder extends Seeder
{
    // le 10 categorie pre-compilate richieste dalla User Story #1
    public $categories = [
        'Elettronica',
        'Motori',
        'Sport',
        'Immobili',
        'Abbigliamento',
        'Casa e giardino',
        'Libri e riviste',
        'Musica e film',
        'Giocattoli e collezionismo',
        'Animali',
    ];

    /**
     * Crea una riga nella tabella categories per ogni categoria dell'array.
     */
    public function run(): void
    {
        foreach ($this->categories as $category) {
            // firstOrCreate così posso rilanciare il seeder senza duplicati
            Category::firstOrCreate(['name' => $category]);
        }
    }
}
