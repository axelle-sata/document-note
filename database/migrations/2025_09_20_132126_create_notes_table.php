<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécuter les migrations.
     */
    public function up(): void
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->id(); // clé primaire auto-incrémentée
            $table->string('title'); // le titre de la note (max 255 caractères)
            $table->text('content'); // contenu de la note (long texte)
            $table->timestamps(); // colonnes created_at et updated_at
        });
    }

    /**
     * Annuler les migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};
