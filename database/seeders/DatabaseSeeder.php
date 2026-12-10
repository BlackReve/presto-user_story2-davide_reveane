<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Popola il database: categorie e dati di prova.
     */
    public function run(): void
    {
        $this->call([
            CategoriesSeeder::class,
            // utenti e annunci di prova (password di tutti: password)
            DemoSeeder::class,
        ]);
    }
}
