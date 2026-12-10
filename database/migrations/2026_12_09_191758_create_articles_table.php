<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crea la tabella degli annunci.
     */
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->decimal('price', 10, 2);

            // relazione 1-N: una categoria ha molti annunci
            $table->foreignId('category_id')->constrained()->restrictOnDelete();

            // relazione 1-N: un utente ha molti annunci (se elimino l'utente spariscono anche i suoi annunci)
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Elimina la tabella degli annunci.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
