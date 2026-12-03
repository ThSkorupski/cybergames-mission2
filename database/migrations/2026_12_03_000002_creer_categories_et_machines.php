<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories_machines', function (Blueprint $table) {
            $table->id();
            $table->string('libelle', 100)->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('machines', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 50)->unique();
            // restrictOnDelete : la base refuse de supprimer une catégorie encore utilisée
            $table->foreignId('categorie_id')->constrained('categories_machines')->restrictOnDelete();
            $table->string('statut', 20)->default('disponible');
            $table->timestamps();
        });

        Schema::create('jeux', function (Blueprint $table) {
            $table->id();
            $table->string('titre', 150)->unique();
            $table->string('editeur', 100)->nullable();
            $table->timestamps();
        });

        // Table de liaison : une machine a plusieurs jeux, un jeu est sur plusieurs machines
        Schema::create('jeu_machine', function (Blueprint $table) {
            $table->foreignId('jeu_id')->constrained('jeux')->cascadeOnDelete();
            $table->foreignId('machine_id')->constrained('machines')->cascadeOnDelete();
            $table->primary(['jeu_id', 'machine_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jeu_machine');
        Schema::dropIfExists('jeux');
        Schema::dropIfExists('machines');
        Schema::dropIfExists('categories_machines');
    }
};
