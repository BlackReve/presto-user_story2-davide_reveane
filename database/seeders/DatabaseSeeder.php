<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Popola il database: per ora solo le categorie.
     */
    public function run(): void
    {
        $this->call(CategoriesSeeder::class);
    }
}
