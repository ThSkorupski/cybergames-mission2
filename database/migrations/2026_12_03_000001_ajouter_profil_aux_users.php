<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['name', 'email_verified_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('nom', 100)->after('id');
            $table->string('prenom', 100)->after('nom');
            $table->string('pseudo', 50)->nullable()->unique()->after('prenom');
            $table->string('role', 20)->default('client')->after('password');
            // false = compte désactivé : la connexion sera refusée
            $table->boolean('actif')->default(true)->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['pseudo']);
            $table->dropColumn(['nom', 'prenom', 'pseudo', 'role', 'actif']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->default('')->after('id');
            $table->timestamp('email_verified_at')->nullable()->after('email');
        });
    }
};
