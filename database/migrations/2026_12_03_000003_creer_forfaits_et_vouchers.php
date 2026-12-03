<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('forfaits', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 100);
            $table->unsignedInteger('duree_minutes');
            $table->decimal('prix', 6, 2);
            $table->foreignId('categorie_id')->constrained('categories_machines')->restrictOnDelete();
            // false = archivé : plus proposé à l'attribution, mais gardé pour l'historique
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });

        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->foreignId('client_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('forfait_id')->constrained('forfaits')->restrictOnDelete();
            // copies du forfait au moment de l'attribution
            $table->unsignedInteger('duree_minutes');
            $table->foreignId('categorie_id')->constrained('categories_machines')->restrictOnDelete();
            // traçabilité : qui a attribué le voucher
            $table->foreignId('attribue_par_id')->constrained('users')->restrictOnDelete();
            $table->dateTime('date_attribution');
            $table->dateTime('date_expiration')->nullable();
            // vides tant que le voucher n'est pas démarré
            $table->dateTime('date_debut')->nullable();
            $table->dateTime('date_fin')->nullable();
            $table->foreignId('machine_id')->nullable()->constrained('machines')->restrictOnDelete();
            $table->timestamps();

            // accélère la question « cette machine est-elle occupée ? »
            $table->index(['machine_id', 'date_fin']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vouchers');
        Schema::dropIfExists('forfaits');
    }
};
