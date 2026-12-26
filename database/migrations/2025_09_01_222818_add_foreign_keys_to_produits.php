<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('produits', function (Blueprint $table) {
            // Catégorie (nullable pour les anciens enregistrements)
            if (!Schema::hasColumn('produits', 'categorie_id')) {
                $table->foreignId('categorie_id')
                      ->nullable()
                      ->constrained('categories')
                      ->nullOnDelete()
                      ->after('categorie'); // après ton ancien champ string
            }

            // Type (nullable aussi)
            if (!Schema::hasColumn('produits', 'type_id')) {
                $table->foreignId('type_id')
                      ->nullable()
                      ->constrained('types')
                      ->nullOnDelete()
                      ->after('type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('produits', function (Blueprint $table) {
            if (Schema::hasColumn('produits','type_id')) {
                $table->dropConstrainedForeignId('type_id');
            }
            if (Schema::hasColumn('produits','categorie_id')) {
                $table->dropConstrainedForeignId('categorie_id');
            }
        });
    }
};
